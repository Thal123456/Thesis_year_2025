<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'user-include/user_head.php'; ?>

<body>
    <?php include 'user-include/user_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'user-include/user_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Frequently Asked Questions</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>This enables you to both oversee the details of the room and to change the room status.</span>
            </div>
            <div class="box-info-container">
                <div class="faq-section">
                    <div class="header" style="margin-bottom: 10px;">
                        <h3>Booking questions</h3>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <span>How do I book a room at the hostel?</span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 0, 0);">
                            <p>Booking a room is simple! Just visit our website, select your preferred dates and room
                                type, and follow the prompts. Once you complete your booking, we’ll send you a
                                confirmation email with all the details. If you prefer, you can also drop by for a
                                walk-in reservation, but please note that availability might be limited. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <span>Can I book a room for someone else? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 0, 0);">
                            <p>Absolutely! When booking for someone else, just make sure to provide their name and
                                contact details in the form so everything is set up correctly for them. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <span>Do I need to pay in advance?</span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 0, 0);">
                            <p>Yes, we do require a deposit of 50% to secure your booking. The remaining balance can be
                                paid when you arrive or before you check out whichever works best for you. </p>
                        </div>
                    </div>
                </div>
                <div class="faq-section">
                    <div class="header" style="margin-bottom: 10px;">
                        <h3>Facilities & Services </h3>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(238, 199, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Does the hostel offer free Wi-Fi? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(238, 199, 0);">
                            <p>Yes, free Wi-Fi is available throughout the property, so you can stay connected during
                                your stay. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(238, 199, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Is breakfast included in the room rate? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(238, 199, 0);">
                            <p>Yes?, we include a complimentary breakfast with most room types. You can double-check the
                                booking details to confirm if breakfast is included in your stay. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(238, 199, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Can I store my luggage before check-in or after check-out? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(238, 199, 0);">
                            <p>Of course! If we have space available, you’re welcome to store your luggage with us. If
                                not, feel free to relax in the lobby, which has comfy seating and plenty of room for
                                your bags. </p>
                        </div>
                    </div>
                </div>
                <div class="faq-section">
                    <div class="header" style="margin-bottom: 10px;">
                        <h3>Arrival Time & Departure Time </h3>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(0, 163, 24);"
                            onclick="toggleFAQ(this)">
                            <span>What are the arrival and departure times? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 163, 24);">
                            <p>Our hostel offers a flexible 21-hour stay period. This gives you plenty of time to enjoy
                                your stay without feeling rushed. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(0, 163, 24);"
                            onclick="toggleFAQ(this)">
                            <span>Do I need to bring an ID for check-in? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 163, 24);">
                            <p>Yes, please bring a valid photo ID with you, such as a passport or a government-issued
                                ID. It’s a quick and easy step to ensure a smooth check-in process.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="faq-section">
                    <div class="header" style="margin-bottom: 10px;">
                        <h3>Policies & Requirements </h3>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(237, 0, 0);"
                            onclick="toggleFAQ(this)">
                            <span> Is the hostel suitable for families? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(237, 0, 0);">
                            <p>Yes, we’re proud to be family-friendly! We offer rooms and amenities designed to make
                                families feel comfortable and at home. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(237, 0, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Are pets allowed in the hostel? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(237, 0, 0);">
                            <p>Unfortunately, we don’t allow pets in the hostel. We hope you understand! </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(237, 0, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Is there an age restriction for staying at the hostel? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(237, 0, 0);">
                            <p>Guests need to be at least 18 years old to book a room. If you’re traveling with minors,
                                they must be accompanied by a parent or legal guardian. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(237, 0, 0);"
                            onclick="toggleFAQ(this)">
                            <span>Do you have a smoking policy? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(237, 0, 0);">
                            <p>Yes, our hostel is entirely smoke-free. Being located on school grounds, we’re committed
                                to promoting a healthy environment for everyone. </p>
                        </div>
                    </div>
                </div>
                <div class="faq-section">
                    <div class="header" style="margin-bottom: 10px;">
                        <h3>Special Requests </h3>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(0, 151, 171);"
                            onclick="toggleFAQ(this)">
                            <span> Can I request a specific room or bed? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 151, 171);">
                            <p>We’ll do our best to accommodate your request! However, room or bed availability depends
                                on what’s open at the time and may involve additional costs. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(0, 151, 171);"
                            onclick="toggleFAQ(this)">
                            <span>Do you offer group discounts? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 151, 171);">
                            <p>Yes, we do! Group bookings often qualify for discounts. Reach out to us directly, and
                                we’ll be happy to provide more details. </p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" style="border-left: 5px solid rgb(0, 151, 171);"
                            onclick="toggleFAQ(this)">
                            <span>Can I host events or parties at the hostel? </span>
                            <i class="arrow ph-bold ph-caret-down"></i>
                        </div>
                        <div class="faq-answer" style="display: none; border-left: 5px solid rgb(0, 151, 171);">
                            <p>Definitely! We have common areas and event spaces available for hosting. Contact us to
                                discuss your needs, and we’ll help you plan something great. </p>
                        </div>
                    </div>
                    <div class="faq-des"
                        style="background-color: #e4e4e491; border-radius: 5px; color: gray; font-size: 13.5px; margin: 30px 0 10px 0; padding: 20px;">
                        <span>Did you see the answers to your questions? Don't be afraid to ask for more! Contact us
                            through our email, contact number, or social media accounts for further
                            clarifications.</span>
                    </div>
                </div>
            </div>

        </main>
    </div>
    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            answer.style.display = answer.style.display === "none" ? "block" : "none";
            element.classList.toggle('active'); // Toggle active class for arrow rotation
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/roombooking.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const arrow = element.querySelector('.arrow');

            // Toggle active class on question
            element.classList.toggle('active');

            // Toggle answer visibility
            if (answer.style.display === 'none' || !answer.style.display) {
                answer.style.display = 'block';
                answer.classList.add('show');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                answer.classList.remove('show');
                arrow.style.transform = 'rotate(0deg)';
                setTimeout(() => {
                    answer.style.display = 'none';
                }, 300); // Match transition duration
            }
        }

        // Add smooth scrolling for better UX
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function () {
                setTimeout(() => {
                    this.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 300);
            });
        });
    </script>
</body>
<style>
    main {
        position: relative;
        left: 265px;
        width: 82%;
        transition: all 0.3s ease;
        padding: 30px 30px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        float: right;
        margin-left: 16%;
        margin-bottom: 15px;
    }

    .horizontal-box {
        border-radius: 5px;
    }

    .four-box-container {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 5px 0 20px 0;
    }

    .box-info-container {
        margin: 14px 0 0 0;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .box-container-title {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .faq-section {
        margin: 20px 0;
        padding: 20px;
        /* Increased padding for better spacing */
        background-color: #f9f9f9;
        /* Light background for contrast */
        border-radius: 10px;
        /* More rounded corners */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* Deeper shadow for depth */
    }

    .faq-item {
        border-bottom: 1px solid #ddd;
        padding: 15px 0;
        /* Increased padding for better spacing */
    }

    .faq-item:last-child {
        border-bottom: none;
        /* Remove border for the last item */
    }

    .faq-question {
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        /* Add padding for better click area */
        background-color: #ffffff;
        /* White background for questions */
        border-radius: 5px;
        /* Rounded corners for questions */
        transition: background-color 0.3s, transform 0.3s;
        /* Smooth transitions */
        border-left: 5px solid #1c2531
    }

    .faq-question:hover {
        background-color: #e0e0e0;
        /* Change background on hover */
        transform: scale(1.02);
        /* Slightly scale up on hover */
    }

    .faq-question span {

        font-weight: 600;
    }

    .faq-answer {
        padding: 10px 25px;
        color: #555;
        /* Darker text for answers */
        font-size: 15px;
        /* Slightly larger font for answers */
        line-height: 1.6;
        /* Improved line height for readability */
        background-color: #f1f1f1;
        /* Light background for answers */
        border-left: 5px solid #ffd100;
        /* Left border for emphasis */
        border-radius: 5px;
        /* Rounded corners for answers */
        margin-top: 5px;
        /* Space between question and answer */
        display: none;
        /* Initially hidden */
    }

    .arrow {
        transition: transform 0.3s;
        /* Smooth arrow rotation */
        font-size: 18px;
        /* Increase arrow size */
    }

    .faq-question.active .arrow {
        transform: rotate(180deg);
        /* Rotate arrow when active */
    }

    @media (max-width: 425px) {
        #main-content {
            width: 100%;
            overflow-x: hidden;
        }

        main {
            position: relative;
            width: 106%;
            transition: all 0.3s ease;
            padding: 30px 30px;
            left: -3%;
        }

        /* Header Section */
        .box-container-title {
            padding: 0;
        }

        .box-container-title span {
            font-size: 20px !important;
        }

        .four-box-container {
            padding: 0;
            margin: 0;
        }

        .four-box-container span {
            font-size: 13px !important;
            line-height: 1.5;
        }

        /* FAQ Container */
        .box-info-container {
            padding: 10px;
        }

        .faq-section {
            margin-bottom: 25px;
        }

        .faq-section .header h3 {
            font-size: 16px;
            margin: 0;
            padding: 10px 0;
            color: #333;
        }

        /* FAQ Items */
        .faq-item {
            margin-bottom: 10px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .faq-question {
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .faq-question span {
            font-size: 14px;
            font-weight: 500;
            flex: 1;
            padding-right: 10px;
            line-height: 1.4;
        }

        .faq-question .arrow {
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .faq-question.active .arrow {
            transform: rotate(180deg);
        }

        /* FAQ Answers */
        .faq-answer {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-answer.show {
            padding: 15px;
            max-height: 500px;
        }

        .faq-answer p {
            font-size: 13px;
            line-height: 1.6;
            color: #666;
            margin: 0;
        }

        /* Category Colors */
        .faq-question[style*="border-left"] {
            border-left-width: 4px !important;
        }

        .faq-answer[style*="border-left"] {
            border-left-width: 4px !important;
        }

        /* Description Box */
        .faq-des {
            margin: 20px 0 !important;
            padding: 15px !important;
            border-radius: 8px !important;
            background-color: #f8f9fa !important;
        }

        .faq-des span {
            font-size: 12px !important;
            line-height: 1.5;
            display: block;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .faq-answer.show {
            animation: fadeIn 0.3s ease;
        }
    }

    /* Touch Device Optimizations */
    @media (max-width: 425px) and (hover: none) {
        .faq-question {
            -webkit-tap-highlight-color: transparent;
        }

        .faq-question:active {
            background-color: #f5f5f5;
        }

        /* Improved touch targets */
        .faq-question {
            min-height: 44px;
            padding: 12px 15px;
        }
    }
</style>

</html>