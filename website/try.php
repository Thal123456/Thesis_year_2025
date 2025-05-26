<?php
session_start();
include '../php/connection.php';

$arrival_date = isset($_GET['arrival_date']) ? $_GET['arrival_date'] : ''; 
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';
$roomtype = isset($_POST['roomtype']) ? $_POST['roomtype'] : '';
$roomnumber = isset($_POST['roomnumber']) ? $_POST['roomnumber'] : '';

$sql3 = "SELECT roomnumber FROM add_room_management";
$result3 = $conn->query($sql3);

$roomnumbers = array();
if ($result3->num_rows > 0) {
    while ($row = $result3->fetch_assoc()) {
        $roomnumbers[] = $row["roomnumber"];
    }
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $email, $phone);
$stmt->fetch();
$stmt->close();


$fullname_parts = explode(' ', $fullname);
$firstname = isset($fullname_parts[0]) ? $fullname_parts[0] : '';
$middlename = isset($fullname_parts[1]) ? $fullname_parts[1] : '';
$lastname = isset($fullname_parts[2]) ? $fullname_parts[2] : '';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .step-circles {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            position: relative;
            gap: 90px;
        }

        .step-circles {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            position: relative;
        }

        .step-circle-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .step-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #1c2531;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 17px;
            transition: background-color 0.3s;
            z-index: 1;
        }

        /* Line between the circles */
        .step-line {
            position: absolute;
            width: 100%;
            height: 3px;
            background-color: #ccc;
            top: 50%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
        }

        .step-circle.active {
            background-color: #4CAF50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th {
            background-color: #afaeae61;
            color: #000000;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }


        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            color: black;
            font-family: 'Times New Roman', Times, serif;
            font-size: 15px;
        }



        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        #personal-info-form {
            width: 100%;
        }

        .mod label {
            font-family: 'Times New Roman', Times, serif;
            color: black;
        }

        .input-field {
            margin: 10px 0;
        }

        .input-field label {
            font-size: 17px;
        }


        .input-field input {
            width: 90%;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 0px;
            font-size: 13px;
            margin-top: 5px;
        }

        button {
            background-color: #1c2531;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #fdbe00d3;
            /* Darker green on hover */
        }

        .btn-mod {
            display: flex;
            align-items: center;
            justify-content: end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100vh;">
        <div style="border: 1px solid #ccc; padding: 20px; width: 80%; max-width: 800px; margin-bottom: 10px;">
            <div class="step-circles">
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-1" style="background-color:#ffc000">1</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-2" style="background-color:#ffc000">2</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-3" style="background-color:#ffc000">3</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-4">4</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-5">5</div>
                </div>
            </div>
        </div>
        <div style="border: 1px solid #ccc; padding: 20px; width: 80%; max-width: 800px;">
            <div class="step-title"
                style="display: flex; justify-content: center; align-items: center; font-size: 24px;  font-weight: bold;">
                <span style="font-family:'Times New Roman', Times, serif; color: black;"> Step 3:
                    Room Booking</span>
            </div>
            <form action="process_booking.php" method="POST" enctype="multipart/form-data">
                        <div class="guest-info-title">
                            <h2>Guest Details</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>First Name<span style="color:red"> *</span></label>
                                <input type="text" id="fullname" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Middle Name<span style="color:red"> *</span></label>
                                <input type="text" id="fullname" name="middlename"
                                value="<?php echo htmlspecialchars($middlename); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name<span style="color:red"> *</span></label>
                                <input type="text" id="fullname" name="lastname"
                                value="<?php echo htmlspecialchars($lastname); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Email<span style="color:red"> *</span></label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Address<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="address" required><br><br>
                            </div>
                        </div>

                        <div class="guest-info-row" style="margin-top:-3%;">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input type="tel" id="contact" name="contact" value="<?php echo htmlspecialchars($phone); ?>" required>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of Adult Guest<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numguest" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of Children<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numchild" required><br><br>
                            </div>
                        </div>
                        <div class="guest-info-title">
                            <h2>Room Details</h2>
                        </div>

                        <?php
                            $roomNumber = isset($_GET['roomnumber']) ? htmlspecialchars($_GET['roomnumber']) : '';
                            $roomType = isset($_GET['roomtype']) ? htmlspecialchars($_GET['roomtype']) : '';
                            ?>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Room Type<span style="color:red"> *</span></label>
                                <input class="form-control" name="roomtype" id="room-type" value="<?php echo $roomType; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="text" name="room_number" id="room-number" value="<?php echo $roomNumber; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input type="date" id="arrival_date" name="arrival_date" value="<?php echo htmlspecialchars($arrival_date); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input type="date" id="departure_date" name="departure_date" value="<?php echo htmlspecialchars($departure_date); ?>" required>
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 66.5%;">
                                <label>Amount<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="amount" required>
                            </div>

                            <div class="form-group">
                                <p id="daysDisplay" class="text-center fw-bold"
                                    style="color: #007bff; align-items: center; justify-content:center;"></p>
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="hidden" required>
                            </div>
                        </div>
                        
                        <div class="guest-info-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Accompany By:<span style="color:red"> *</span></label>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <input class="form-control" type="text" name="accompany" required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="submit">Submit</button>
                        </div>
                    </form>

                    
</body>

</html>
