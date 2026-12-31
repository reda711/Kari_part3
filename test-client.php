<?php

declare(strict_types=1);

require_once __DIR__ . "/classes/Client.php";

$tests = [
    ["Valid client", "Amrani", "Sara", "0612345678", true],
    ["Valid telephone", "Bennani", "Karim", "0698765432", true],
    ["Short name", "A", "Sara", "0612345678", false],
    ["Empty name", "", "Sara", "0612345678", false],
    ["Whitespace name", "   ", "Sara", "0612345678", false],
    ["Long name", str_repeat("A", 41), "Sara", "0612345678", false],
    ["Minimum name length", "Al", "Sara", "0612345678", true],
    ["Maximum name length", str_repeat("A", 40), "Sara", "0612345678", true],
    ["Wrong telephone prefix", "Amrani", "Sara", "0712345678", false],
    ["Short telephone", "Amrani", "Sara", "061234567", false],
    ["Long telephone", "Amrani", "Sara", "06123456789", false],
    ["Telephone with letters", "Amrani", "Sara", "061234567a", false],
    ["Empty telephone", "Amrani", "Sara", "", false],
    ["Telephone 1234", "Amrani", "Sara", "1234", false],
];

$passed = 0;

foreach ($tests as [$description, $nom, $prenom, $telephone, $expected]) {
    try {
        $client = new Client($nom, $prenom, $telephone);
        $actual = true;
        $message = "Client created successfully";
    } catch (InvalidArgumentException $e) {
        $actual = false;
        $message = $e->getMessage();
    }

    if ($actual === $expected) {
        echo "<span style='color:green'>PASS</span>";
        $passed++;
    } else {
        echo "<span style='color:red'>FAIL</span>";
    }

    echo " — $description : " . htmlspecialchars($message) . "<br>";
}

echo "<hr>";
echo "Total: $passed / " . count($tests);

echo "<h3>Encapsulation test</h3>";

try {
    $client = new Client("Amrani", "Sara", "0612345678");
    $client->telephone = "abc";

    echo "FAIL: Private property was modified.";
} catch (Error $e) {
    echo "PASS: Private property is protected.";
}
