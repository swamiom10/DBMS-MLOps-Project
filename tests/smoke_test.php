<?php
/*
 * End-to-end smoke test for the Docker stack.
 *
 * Run from the project root while `docker compose up -d` is running:
 *     php tests/smoke_test.php
 *
 * It registers a student and an admin, uploads a PDF, approves it, then checks
 * browse, download and rating. Exits with status 1 if any step fails.
 *
 * Optional environment variables:
 *   BASE_URL           default http://localhost:8080
 *   DB_ROOT_PASSWORD   default root_pass (the docker-compose.yml default)
 *   DB_NAME            default student_notes_db
 */

$base   = rtrim(getenv("BASE_URL") ?: "http://localhost:8080", "/");
$rootPw = getenv("DB_ROOT_PASSWORD") ?: "root_pass";
$dbName = getenv("DB_NAME") ?: "student_notes_db";
$pdf    = __DIR__ . "/../storage/notes/phase2pptpptx.pdf";
$tmp    = sys_get_temp_dir();
$run    = bin2hex(random_bytes(3));
$title  = "Smoke Test Note $run";
$failed = 0;

function check($name, $ok, $detail = "")
{
    global $failed;
    if (!$ok) {
        $failed++;
    }
    printf("%-34s %s %s\n", $name, $ok ? "PASS" : "FAIL", $ok ? "" : $detail);
    return $ok;
}

// Send a request and return [status, headers, body]. Cookies are kept in $jar.
function http($method, $url, $jar, $fields = null)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_TIMEOUT        => 30,
    ]);
    if ($method === "POST") {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    }
    $response = curl_exec($ch);
    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return [0, "", $err];
    }
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $size   = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    return [$status, substr($response, 0, $size), substr($response, $size)];
}

// Run an SQL statement inside the db container and return its output.
function db($sql)
{
    global $rootPw, $dbName;
    $cmd = "docker compose exec -T db mysql -N -B -uroot "
         . escapeshellarg("-p" . $rootPw) . " " . escapeshellarg($dbName)
         . " -e " . escapeshellarg($sql)
         . (stripos(PHP_OS, "WIN") === 0 ? " 2>NUL" : " 2>/dev/null"); // hide mysql's password warning
    return trim((string) shell_exec($cmd));
}

// Wait for the web container to answer.
$ready = false;
for ($i = 0; $i < 60; $i++) {
    [$status] = http("GET", "$base/login.php", "$tmp/smoke_ready_$run.txt");
    if ($status === 200) {
        $ready = true;
        break;
    }
    sleep(2);
}
if (!check("app is up at $base", $ready, "no 200 from /login.php after 120s")) {
    exit(1);
}

$studentEmail = "student_$run@test.com";
$adminEmail   = "admin_$run@test.com";
$password     = "Passw0rd!";

// Register both users
foreach ([["Test Student", $studentEmail], ["Test Admin", $adminEmail]] as [$name, $email]) {
    [$s, , $body] = http("POST", "$base/register.php", "$tmp/smoke_reg_$run.txt", http_build_query([
        "name" => $name, "email" => $email, "password" => $password,
    ]));
    check("register $email", strpos($body, "Account created successfully") !== false, "HTTP $s");
}

db("UPDATE users SET role='admin' WHERE email='$adminEmail'");
check("admin role set in database", db("SELECT role FROM users WHERE email='$adminEmail'") === "admin");

// Student: log in and upload a PDF
$sJar = "$tmp/smoke_student_$run.txt";
[$s, $h] = http("POST", "$base/login.php", $sJar, http_build_query(["email" => $studentEmail, "password" => $password]));
check("student login", stripos($h, "Location: dashboard.php") !== false, "HTTP $s");

[$s, , $body] = http("POST", "$base/upload.php", $sJar, [
    "title"       => $title,
    "subject_id"  => "1",
    "description" => "uploaded by the smoke test",
    "notes_file"  => new CURLFile($pdf, "application/pdf", "smoke.pdf"),
]);
$noteId = db("SELECT note_id FROM notes WHERE title='$title'");
check("upload PDF (note saved as pending)", $noteId !== "" && db("SELECT status FROM notes WHERE note_id=$noteId") === "pending", "HTTP $s");

// Admin: log in and approve
$aJar = "$tmp/smoke_admin_$run.txt";
[$s, $h] = http("POST", "$base/login.php", $aJar, http_build_query(["email" => $adminEmail, "password" => $password]));
check("admin login", stripos($h, "Location: dashboard.php") !== false, "HTTP $s");

[$s, , $body] = http("POST", "$base/admin.php", $aJar, http_build_query(["note_id" => $noteId, "action" => "approved"]));
check("admin approves note", strpos($body, "approved successfully") !== false, "HTTP $s");

// Student: browse, download, rate
[$s, , $body] = http("GET", "$base/browse.php", $sJar);
check("browse lists the approved note", strpos($body, $title) !== false && strpos($body, "Fatal error") === false, "HTTP $s");

[$s, , $body] = http("GET", "$base/download.php?id=$noteId", $sJar);
check("download returns a PDF", $s === 200 && substr($body, 0, 5) === "%PDF-", "HTTP $s");
check("download is logged", db("SELECT COUNT(*) FROM downloads WHERE note_id=$noteId") === "1");

[$s, , $body] = http("POST", "$base/rate.php", $sJar, http_build_query(["note_id" => $noteId, "rating" => 5, "review" => "Great notes $run"]));
check("submit rating", strpos($body, "submitted successfully") !== false, "HTTP $s");

[$s, , $body] = http("GET", "$base/browse.php", $sJar);
check("browse shows rating and review", strpos($body, "Great notes $run") !== false && strpos($body, "1 ratings") !== false, "HTTP $s");

echo $failed === 0 ? "\nAll checks passed.\n" : "\n$failed check(s) failed.\n";
exit($failed === 0 ? 0 : 1);
