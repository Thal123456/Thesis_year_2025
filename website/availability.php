<?php
include '../php/connection.php';

$arrival_date = isset($_GET['arrival_date']) ? $_GET['arrival_date'] : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
}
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
            width: 100%;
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
        <input type="hidden" id="arrival" value="<?php echo htmlspecialchars($arrival_date); ?>" required>
        <input type="hidden" id="departure" value="<?php echo htmlspecialchars($departure_date); ?>" required>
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
                    <div class="step-circle" id="circle-3">3</div>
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
                style="display: flex; justify-content: center; align-items: center; font-size: 24px; margin: 15px; font-weight: bold;">
                <span style="font-family:'Times New Roman', Times, serif; color: black;">Step 2: Choose
                    What
                    to Avail</span>
            </div>
            <div class="con" style="display: flex; flex-wrap: wrap; width: 100%; gap: 20px;">
                <div
                    style="display: flex; justify-content: center; align-items: center; border: 1px solid #ccc; border-radius: 5px; flex: 1;">
                    <div style="flex: 1; color: black; padding: 20px; text-align: center; border-radius: 5px;">
                        <img src="facility.jpg" alt="Room Description"
                            style="width: 100%; height: 200px; border-radius: 5px;">
                        <button
                            onclick="window.location.href='room_availability.php?arrival_date=<?php echo urlencode($arrival_date); ?>&departure_date=<?php echo urlencode($departure_date); ?>'"
                            style="width: 100%;">Room</button>
                    </div>
                </div>
                <div
                    style="display: flex; justify-content: center; align-items: center; border: 1px solid #ccc; border-radius: 5px; flex: 1;">
                    <div style="flex: 1; color: black; padding: 20px; text-align: center; border-radius: 5px;">
                        <img src="facility.jpg" alt="Facility Description"
                            style="width: 100%; height: 200px; border-radius: 5px;">
                        <button
                            onclick="window.location.href='facility_availability.php?arrival_date=<?php echo urlencode($arrival_date); ?>&departure_date=<?php echo urlencode($departure_date); ?>'"
                            style="width: 100%;">Facility</button>
                    </div>
                </div>
            </div>
            <div class="btn-mod">
                <button type="button" onclick="window.history.back()">Back</button>
                <button
                    onclick="window.location.href='check_availability.php?arrival_date=<?php echo urlencode($arrival_date); ?>&departure_date=<?php echo urlencode($departure_date); ?>'">Back</button>
            </div>
        </div>
    </div>
</body>

</html>