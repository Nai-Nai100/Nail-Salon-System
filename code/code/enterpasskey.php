<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Passcode</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF69B4',
                        secondary: '#6366F1'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        .dot {
            transition: all 0.3s ease;
        }

        .dot.filled {
            background-color: #4F46E5;
            transform: scale(0.9);
        }

        .keypad-button {
            transition: all 0.15s ease;
        }

        .keypad-button:active {
            transform: scale(0.95);
            background-color: #EEF2FF;
        }

        .shake {
            animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) both;
        }

        @keyframes shake {

            10%,
            90% {
                transform: translateX(-1px);
            }

            20%,
            80% {
                transform: translateX(2px);
            }

            30%,
            50%,
            70% {
                transform: translateX(-4px);
            }

            40%,
            60% {
                transform: translateX(4px);
            }
        }

        .success-animation {
            animation: success 0.5s ease forwards;
        }

        @keyframes success {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center">
    <div class="w-full max-w-md mx-auto px-4 py-8">
        <div class="mb-12 text-center">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Enter Passcode</h1>
            <p class="text-gray-600">Please enter your 6-digit security code</p>
        </div>

        <div class="mb-12">
            <div id="passcode-display" class="flex justify-center space-x-4">
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
                <div class="dot w-4 h-4 rounded-full border-2 border-gray-400"></div>
            </div>
            <input type="hidden" id="passcode-input" maxlength="6">
            <div id="error-message" class="text-red-500 text-center mt-4 hidden">
                Incorrect passcode. Please try again.
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-8">
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="1">1</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="2">2</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="3">3</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="4">4</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="5">5</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="6">6</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="7">7</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="8">8</button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="9">9</button>
            <button id="clear-button" class="keypad-button h-16 flex items-center justify-center text-base font-medium text-gray-700 bg-white rounded-button shadow-sm border border-gray-200">
                <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-delete-back-2-line ri-lg"></i>
                </div>
            </button>
            <button class="keypad-button h-16 flex items-center justify-center text-2xl font-medium text-gray-800 bg-white rounded-button shadow-sm border border-gray-200" data-value="0">0</button>
            <button id="submit-button" class="keypad-button h-16 flex items-center justify-center text-base font-medium text-white bg-primary rounded-button shadow-sm whitespace-nowrap !rounded-button">
                <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-check-line ri-lg"></i>
                </div>
            </button>
        </div>

        <div class="flex justify-between items-center">
            <button id="cancel-button" class="text-gray-600 hover:text-gray-900 font-medium whitespace-nowrap !rounded-button">Cancel</button>
            <button id="forgot-button" class="text-primary hover:text-primary/80 font-medium whitespace-nowrap !rounded-button">Forgot Passcode?</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passcodeInput = document.getElementById('passcode-input');
            const dots = document.querySelectorAll('.dot');
            const keypadButtons = document.querySelectorAll('.keypad-button[data-value]');
            const clearButton = document.getElementById('clear-button');
            const submitButton = document.getElementById('submit-button');
            const cancelButton = document.getElementById('cancel-button');
            const forgotButton = document.getElementById('forgot-button');
            const errorMessage = document.getElementById('error-message');
            const passcodeDisplay = document.getElementById('passcode-display');

            let failedAttempts = 0;
            let isLocked = false;

            function updateDots() {
                const length = passcodeInput.value.length;
                dots.forEach((dot, index) => {
                    dot.classList.toggle('filled', index < length);
                });
            }

            function addDigit(digit) {
                if (isLocked) return;
                if (passcodeInput.value.length < 6) {
                    passcodeInput.value += digit;
                    updateDots();

                    if (passcodeInput.value.length === 6) {
                        setTimeout(validatePasscode, 300);
                    }
                }
            }

            function clearLastDigit() {
                if (passcodeInput.value.length > 0) {
                    passcodeInput.value = passcodeInput.value.slice(0, -1);
                    updateDots();
                    errorMessage.classList.add('hidden');
                }
            }

            function clearPasscode() {
                passcodeInput.value = '';
                updateDots();
                errorMessage.classList.add('hidden');
            }

            function validatePasscode() {
                if (passcodeInput.value.length !== 6) return; // Ensure full passcode is entered

                const passkey = passcodeInput.value;

                fetch('check_passkey.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `passkey=${encodeURIComponent(passkey)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            passcodeDisplay.classList.add('success-animation');
                            setTimeout(() => {
                                window.location.href = 'yourpwd.php'; // Redirect after success
                            }, 500);
                        } else {
                            failedAttempts++;
                            passcodeDisplay.classList.add('shake');
                            errorMessage.textContent = data.message;
                            errorMessage.classList.remove('hidden');

                            setTimeout(() => {
                                passcodeDisplay.classList.remove('shake');
                                clearPasscode();
                            }, 500);

                            if (failedAttempts >= 3) {
                                isLocked = true;
                                errorMessage.textContent = 'Too many attempts. Try again in 30 seconds.';

                                setTimeout(() => {
                                    isLocked = false;
                                    failedAttempts = 0;
                                    errorMessage.textContent = 'Incorrect passcode. Please try again.';
                                    errorMessage.classList.add('hidden');
                                }, 30000);
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Event listeners
            keypadButtons.forEach(button => {
                button.addEventListener('click', () => addDigit(button.getAttribute('data-value')));
            });

            clearButton.addEventListener('click', clearLastDigit);

            submitButton.addEventListener('click', () => {
                if (passcodeInput.value.length === 6) {
                    validatePasscode();
                }
            });

            cancelButton.addEventListener('click', () => {
                clearPasscode();
            });

            forgotButton.addEventListener('click', () => {
                alert('Forgot passcode functionality is still in process');
            });

            // Keyboard support
            document.addEventListener('keydown', (e) => {
                if (e.key >= '0' && e.key <= '9') {
                    addDigit(e.key);
                } else if (e.key === 'Backspace') {
                    clearLastDigit();
                } else if (e.key === 'Enter' && passcodeInput.value.length === 6) {
                    validatePasscode();
                } else if (e.key === 'Escape') {
                    clearPasscode();
                }
            });
        });
    </script>
</body>

</html>