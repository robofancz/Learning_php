<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>
        Learning PHP Basics
    </h1>

    <?php
        // Single line comment

        /*
            Multi-line comment
        */

        // Output text
        echo "Hello, World!<br>";

        // Variables
        $greeting = "Hello";
        $name = "Alice";
        echo "$greeting, $name!<br>";

        // Data types
        $integer = 42;
        $float = 3.14;
        $boolean = true;
        $array = array("apple", "banana", "cherry");
        $associativeArray = array("first" => "John", "last" => "Doe");
        echo "Integer: $integer, Float: $float, Boolean: $boolean<br>";
        echo "Array: " . implode(", ", $array) . "<br>";
        echo "Associative Array: " . $associativeArray["first"] . " " . $associativeArray["last"] . "<br>";

        // Control structures
        if ($integer > 40) {
            echo "$integer is greater than 40<br>";
        } else {
            echo "$integer is not greater than 40<br>";
        }

        for ($i = 0; $i < count($array); $i++) {
            echo "Fruit: " . $array[$i] . "<br>";
        }

        foreach ($associativeArray as $key => $value) {
            echo "$key: $value<br>";
        }

        // Functions
        function add($a, $b) {
            return $a + $b;
        }
        echo "Sum: " . add(5, 10) . "<br>";

        // Superglobals
        echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
        

        // Form handling
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $userName = htmlspecialchars($_POST['username']);
            echo "Submitted Name: $userName<br>";
        }

        // // Including files
        // include 'footer.php';

        // Error handling
        try {
            if (!file_exists("nonexistentfile.txt")) {
                throw new Exception("File not found.");
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "<br>";
        }
        // Date and time
        echo "Current Date and Time: " . date("Y-m-d H:i:s") . "<br>";
        // Sessions
        session_start();
        $_SESSION['user'] = $name;
        echo "Session User: " . $_SESSION['user'] . "<br>";
        // Cookies
        setcookie("user", $name, time() + (86400 * 30), "/"); // 86400 = 1 day
        if(isset($_COOKIE["user"])) {
            echo "Cookie User: " . $_COOKIE["user"] . "<br>";
        } else {
            echo "Cookie 'user' is not set!<br>";
        }
            // File handling
        $file = fopen("example.txt", "w");
        fwrite($file, "Hello, file!");
        fclose($file);
        $file = fopen("example.txt", "r");
        echo "File Content: " . fread($file, filesize("example.txt")) . "<br>";
        fclose($file);
        // OOP
        class Person {
            public $firstName;
            public $lastName;

            function __construct($firstName, $lastName) {
                $this->firstName = $firstName;
                $this->lastName = $lastName;
            }

            function getFullName() {
                return $this->firstName . " " . $this->lastName;
            }
        }
        $person = new Person("Jane", "Doe");
        echo "Full Name: " . $person->getFullName() . "<br>";

        // // Namespaces
        // namespace MyApp;
        // function myFunction() {
        //     return "Hello from MyApp namespace!";
        // }
        // echo myFunction() . "<br>";
        // Type declarations
        function multiply(int $a, int $b): int {
            return $a * $b;
        }
        echo "Product: " . multiply(5, 10) . "<br>";
        // Anonymous functions
        $greet = function($name) {
            return "Hello, $name!";
        };
        echo $greet("Bob") . "<br>";
        // Closures
        function outerFunction($message) {
            return function($name) use ($message) {
                return "$message, $name!";
            };
        }
        $closure = outerFunction("Hi");
        echo $closure("Charlie") . "<br>";
        // Generators
        function numbers() {
            for ($i = 1; $i <= 5; $i++) {
                yield $i;
            }
        }
        foreach (numbers() as $number) {
            echo "Number: $number<br>";
        }
        // Traits
        trait Logger {
            public function log($message) {
                echo "Log: $message<br>";
            }
        }
        class Application {
            use Logger;
        }
        $app = new Application();
        $app->log("This is a log message.");

        // Type juggling
        $value = "10";
        $sum = $value + 5; // PHP converts string to integer
        echo "Type Juggling Sum: $sum<br>";
        // Null coalescing operator
        $username = $_POST['username'] ?? 'Guest';
        echo "Username: $username<br>";
        // Spaceship operator
        $a = 5;
        $b = 10;
        echo "Spaceship Operator: " . ($a <=> $b) . "<br>"; // Outputs -1
        // Array functions
        $numbers = [1, 2, 3, 4, 5];
        $squared = array_map(function($n) { return $n * $n; }, $numbers);
        echo "Squared Numbers: " . implode(", ", $squared) . "<br>";
        // String functions
        $text = "Hello, World!";
        echo "String Length: " . strlen($text) . "<br>";
        echo "String Position: " . strpos($text, "World") . "<br>";
        // Regular expressions
        $pattern = "/World/";
        if (preg_match($pattern, $text)) {
            echo "Pattern found!<br>";
        } else {
            echo "Pattern not found!<br>";
        }
        // JSON handling
        $jsonString = '{"name": "Alice", "age": 30}';
        $jsonArray = json_decode($jsonString, true);
        echo "JSON Name: " . $jsonArray['name'] . "<br>";
        $newJsonString = json_encode($jsonArray);
        echo "JSON String: " . $newJsonString . "<br>";
        // cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.github.com/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'PHP-cURL');
        $response = curl_exec($ch);
        curl_close($ch);
        echo "cURL Response: " . substr($response, 0, 100) . "...<br>";
        // PHP 8 features
        // Named arguments
        function greetPerson($greeting, $name) {
            return "$greeting, $name!";
        }
        echo greetPerson(name: "Dave", greeting: "Hello") . "<br>";
        // Union types
        function processValue(int|string $value) {
            if (is_int($value)) {
                return $value * 2;
            } else {
                return strtoupper($value);
            }
        }
        echo "Union Types: " . processValue(10) . ", " . processValue("hello") . "<br>";
        // Attributes
        #[\Attribute]
        class ExampleAttribute {
            public function __construct(public string $info) {}
        }
        #[ExampleAttribute("This is an example attribute")]
        class SampleClass {}
        $reflection = new ReflectionClass(SampleClass::class);
        $attributes = $reflection->getAttributes();
        foreach ($attributes as $attribute) {
            $instance = $attribute->newInstance();
            echo "Attribute Info: " . $instance->info . "<br>";
        }

    ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        Name: <input type="text" name="username">
        <input type="submit" value="Submit">
    </form>



    




</body>
</html>