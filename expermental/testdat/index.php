<?php
require_once 'vendor/autoload.php'; // Load the Faker library

$faker = Faker\Factory::create();

// Database connection settings
$host = 'localhost';
$dbname = 'lib_sis';
$username = 'root';
$password = '';

// Create a MySQLi connection
$mysqli = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Generate and insert 100 random records
for ($i = 0; $i < 30; $i++) {
    $MemberID = $faker->randomNumber(5) . '-200';
    $LastName = $faker->lastName;
    $FirstName = $faker->firstName;
    $MiddleName = "F.";
    $Address = $faker->address;
    $BooksBorrowed = 0;
    $PhoneNo = $faker->phoneNumber;
    $CourseID = $faker->numberBetween(1, 5);
    $YearSectionID = $faker->numberBetween(1, 5);
    $YearID = $faker->numberBetween(1, 5);
    $SectionID = $faker->numberBetween(1, 5);
    $TypeId = $faker->numberBetween(1, 5);
    $SchoolYearFrom = '20' . $faker->numberBetween(10, 19);
    $SchoolYearTo = '20' . $faker->numberBetween(20, 29);
    $BirthDate = $faker->dateTimeBetween('-40 years', '-18 years')->format('Y-m-d');
    $DateEnlist = $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d');
    $DatetoGrad = $faker->dateTimeBetween('now', '+4 years')->format('Y-m-d');
    $CurBooksBorrowed = 0;
    
    $Employment = "ssss";
    $Remarks = "";

    // ...

    $OfficeAddress = $faker->address;
    $HeadOfSchool = $faker->name;
    $ParentGuardian = $faker->name;

    $Borrowed = 0;
    $Banned = $faker->randomElement([0, 1]);
    $TranstoAlumni = $faker->randomElement([0, 1]);
    $Deleted = 0;
    $Encoder = $faker->userName;
    $DateEncoded = date('Y-m-d H:i:s');

    $stmt = $mysqli->prepare("INSERT INTO members (MemberID, LastName, FirstName, MiddleName, Address, BooksBorrowed, PhoneNo, CourseID, YearSectionID, YearID, SectionID, TypeId, SchoolYearFrom, SchoolYearTo, BirthDate, DateEnlist, DatetoGrad, CurBooksBorrowed, Employment, OfficeAddress, HeadOfSchool, ParentGuardian, Remarks, Borrowed, Banned, TranstoAlumni, Deleted, Encoder, DateEncoded) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Bind parameters
    $stmt->bind_param("sssssssssssssssssssssssssssss", $MemberID, $LastName, $FirstName, $MiddleName, $Address, $BooksBorrowed, $PhoneNo, $CourseID, $YearSectionID, $YearID, $SectionID, $TypeId, $SchoolYearFrom, $SchoolYearTo, $BirthDate, $DateEnlist, $DatetoGrad, $CurBooksBorrowed, $Employment, $OfficeAddress, $HeadOfSchool, $ParentGuardian, $Remarks, $Borrowed, $Banned, $TranstoAlumni, $Deleted, $Encoder, $DateEncoded);
    
    // Execute the statement
    $stmt->execute();

    echo "Inserted record $i\n";

}

$stmt->close();
$mysqli->close();

echo "Data insertion completed.\n";
?>
