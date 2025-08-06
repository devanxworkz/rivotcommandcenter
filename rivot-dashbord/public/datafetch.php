<?php
header('Content-Type: application/json');

$host = "103.174.148.224";
$port = "5432";
$dbname = "rivotcommandcenterdb";
$user = "rivotcommandcenter";
$password = "123";

$connStr = "host=$host port=$port dbname=$dbname user=$user password=$password";
$conn = pg_connect($connStr);

if (!$conn) {
    echo json_encode(["error" => "❌ Database connection failed."]);
    exit;
}

// Get table name safely
$table = $_GET['table'] ?? '';
if (!$table) {
    echo json_encode(["error" => "❌ Table name is missing."]);
    exit;
}

// Validate the table name against public schema
$check = pg_query_params($conn, "
    SELECT 1 FROM pg_tables 
    WHERE schemaname = 'public' 
    AND tablename = $1
", [$table]);

if (!$check || pg_num_rows($check) === 0) {
    echo json_encode(["error" => "❌ Invalid table name."]);
    exit;
}

// ✅ DO NOT use pg_escape_string here
// Build the final query using safe double quotes around table name
$query = 'SELECT * FROM "' . str_replace('"', '""', $table) . '" LIMIT 100';
$result = pg_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => "❌ Failed to query table."]);
    exit;
}

// Fetch and return data
$data = [];
while ($row = pg_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
pg_close($conn);
?>