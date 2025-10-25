<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Generator</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load QR Code Generator Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        /* Custom styles for the app container */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f9;
        }
        #app-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        #qrcodeDiv {
            border: 1px solid #e5e7eb;
            background-color: white;
            padding: 10px;
            display: inline-block;
            transition: opacity 0.3s ease;
            min-width: 350px; /* Ensure some visibility before generation */
            min-height: 350px;
        }
        /* Style for the QR code canvas/table generated inside the div */
        #qrcodeDiv > * {
            margin: auto;
        }
    </style>
</head>
<body>
                            <div class="page-sub-header">
                                <h3 class="page-title">Add Students</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="<?= page("student/student_main") ?>"  class="btn btn-primary" style="color:white;">back</a>
                                    </li>
                                </ul>
                            </div>

    <!-- Main Application Container -->
    <div id="app-container" class="p-4 w-full">
        <div class="card bg-white p-6 md:p-10 rounded-xl max-w-lg w-full">
            <h1 class="text-3xl font-extrabold text-gray-800 mb-2">QR Code Generator</h1>
            <p class="text-gray-500 mb-6">Enter any text, URL, or data. The QR code will update automatically.</p>

            <!-- Input & Controls -->
            <div class="space-y-4 mb-8">
                <input
                    type="text"
                    id="barcodeInput"
                    placeholder="Enter URL or text (e.g., Hello World!)"
                    maxlength="250"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg"
                    oninput="document.getElementById('generateButton').click();"
                >
                <button
                    id="generateButton"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-150 ease-in-out shadow-lg"
                >
                    Generate QR Code
                </button>
            </div>

            <!-- QR Code Display Area -->
            <div id="messageBox" class="text-sm text-red-600 text-center mb-4 hidden"></div>
            <div id="barcodeContainer" class="w-full flex justify-center">
                <!-- QR Code will be drawn here -->
                <div id="qrcodeDiv" class="rounded-lg opacity-0"></div>
            </div>

            <div id="textOutput" class="text-center mt-4 text-gray-700 font-mono text-sm break-all h-6"></div>
        </div>
    </div>

    <!-- Firebase Imports and Setup (Mandatory environment boilerplate) -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Global variables provided by the environment
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : null;
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

        let db = null;
        let auth = null;
        let userId = 'anonymous';
        let qrCodeInstance = null; // To hold the QRCode object

        const qrcodeDiv = document.getElementById('qrcodeDiv');
        const messageBox = document.getElementById('messageBox');
        const textOutput = document.getElementById('textOutput');
        
        // FIX: Explicitly reference the global QRCode object within the module scope
        const QRCodeConstructor = window.QRCode;

        /**
         * Initializes Firebase and authenticates the user.
         */
        async function initializeFirebaseAndAuth() {
            if (firebaseConfig) {
                try {
                    const app = initializeApp(firebaseConfig);
                    db = getFirestore(app);
                    auth = getAuth(app);

                    if (initialAuthToken) {
                        await signInWithCustomToken(auth, initialAuthToken);
                    } else {
                        await signInAnonymously(auth);
                    }

                    onAuthStateChanged(auth, (user) => {
                        if (user) {
                            userId = user.uid;
                            console.log(`User authenticated: ${userId}`);
                        } else {
                            // User is signed out. Fallback to a random ID for unauthenticated state.
                            userId = crypto.randomUUID();
                            console.log('User signed out. Using anonymous ID.');
                        }
                    });

                } catch (error) {
                    console.error("Firebase initialization or authentication failed:", error);
                }
            } else {
                console.warn("Firebase config not available. Running without persistence features.");
            }
        }

        // Start initialization
        initializeFirebaseAndAuth();

        // ----------------------------------------------------------------
        // QR CODE GENERATION LOGIC
        // ----------------------------------------------------------------
        
        /**
         * Generates the QR code based on the input field's value.
         */
        function handleGeneration() {
            const input = localStorage.getItem("id");
            const sanitizedInput = input.trim();
            
            // Check if the library is available before proceeding
            if (!QRCodeConstructor) {
                messageBox.textContent = "Error: QR Code library failed to load. Please try refreshing.";
                messageBox.classList.remove('hidden');
                console.error("QRCode library (qrcodejs) is not available.");
                return;
            }

            // Reset state
            textOutput.textContent = '';
            qrcodeDiv.classList.add('opacity-0');
            messageBox.classList.add('hidden');
            messageBox.textContent = '';
            
            // Clear previous QR code only if we are generating a *new* instance, otherwise makeCode will handle it.
            if (!qrCodeInstance) {
                 qrcodeDiv.innerHTML = '';
            }


            if (sanitizedInput.length === 0) {
                 messageBox.textContent = "Please enter data to generate the QR code.";
                 messageBox.classList.remove('hidden');
                 return;
            }

            try {
                // Initialize QRCode instance if it doesn't exist, or just update its content
                if (!qrCodeInstance) {
                    // Create the initial instance, which will draw to qrcodeDiv
                    qrCodeInstance = new QRCodeConstructor(qrcodeDiv, {
                        text: sanitizedInput,
                        width: 350,
                        height: 350,
                        colorDark : "#000000",
                        colorLight : "#ffffff",
                        // H is the highest error correction level (recommended for stability)
                        correctLevel : QRCodeConstructor.CorrectLevel.H 
                    });
                } else {
                    // If instance exists, just update the data
                    qrCodeInstance.makeCode(sanitizedInput);
                }
                
                // Display output text and show the QR code
                textOutput.textContent = "";
                qrcodeDiv.classList.remove('opacity-0');

            } catch (error) {
                console.error("QR Code Generation Error:", error);
                messageBox.textContent = "Error generating QR code. The input might be too long or invalid.";
                messageBox.classList.remove('hidden');
            }
        }

        // Attach event listener to the button
        document.getElementById('generateButton').addEventListener('click', handleGeneration);
        
        // Initial draw on load
        document.addEventListener('DOMContentLoaded', () => {
            generateButton.style.display = 'none';
            barcodeInput.style.display = 'none';
            handleGeneration(); // Run once on load
        });

    </script>
</body>
</html>
