<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
        }
        .container {
            background-color: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            width: 100%;
            max-width: 56rem; /* 896px */
        }
        .input-group label {
            font-weight: 500;
            color: #4b5563;
        }
        .input-group input, .input-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            margin-top: 0.25rem;
            transition: border-color 0.2s;
        }
        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25);
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .table-container {
            overflow-x: auto;
        }
        .table-container table {
            width: 100%;
            min-width: 600px;
        }
        .table-container th, .table-container td {
            padding: 1rem 0.5rem;
            text-align: left;
            white-space: nowrap;
        }
        .table-container th {
            color: #6b7280;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .table-container td {
            color: #4b5563;
            border-top: 1px solid #e5e7eb;
        }
        @media (max-width: 640px) {
            .container {
                padding: 1.5rem;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div id="loading" class="text-gray-600">
        <svg class="animate-spin h-8 w-8 text-blue-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </div>

    <div id="main-content" class="container hidden">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 md:mb-0">Student Registration</h1>
            <span id="user-id" class="text-sm font-mono text-gray-500 bg-gray-100 px-3 py-1 rounded-full"></span>
        </div>
        
        <form id="registration" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 form-grid">
                <div class="input-group">
                    <label for="firstName" class="block text-sm">First Name</label>
                    <input type="text" id="firstName" name="firstname"  class="mt-1">
                </div>
                <div class="input-group">
                    <label for="lastName" class="block text-sm">Last Name</label>
                    <input type="text" id="lastName" name="lastname"  class="mt-1">
                </div>
                <div class="input-group">
                    <label for="course" class="block text-sm">Course</label>
                    <input type="text" id="course" name="course"  class="mt-1">
                </div>
                <div class="input-group">
                    <label for="section" class="block text-sm">Section</label>
                    <input type="text" id="section" name="section"  class="mt-1">
                </div>
                <div class="md:col-span-2 input-group">
                    <label for="nstpComponent" class="block text-sm">NSTP Component</label>
                    <select id="nstpComponent" name="component"  class="mt-1">
                        
                    </select>
                </div>
                <div class="input-group">
                    <label for="section" class="block text-sm">@Gmail</label>
                    <input type="text" id="gmail" name="gmail"  class="mt-1">
                </div>
                 <div class="input-group">
                    <label for="section" class="block text-sm">campus</label>
                    <select name="campus" id="campus"></select>
                </div>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 ease-in-out py-3">Register Student</button>
        </form>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, addDoc, onSnapshot, query, deleteDoc, doc, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Set log level to debug for detailed console output
        setLogLevel('debug');

        const loadingIndicator = document.getElementById('loading');
        const mainContent = document.getElementById('main-content');
        const form = document.getElementById('registration-form');
        const tableBody = document.getElementById('student-table-body');
        const userIdSpan = document.getElementById('user-id');

        let db, auth;
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';

        const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');

        // Check if firebase config is not empty
        if (Object.keys(firebaseConfig).length > 0) {
            const app = initializeApp(firebaseConfig);
            auth = getAuth(app);
            db = getFirestore(app);

            // Hide loading and show main content after auth state is determined
            onAuthStateChanged(auth, async (user) => {
                try {
                    if (user) {
                        userIdSpan.textContent = `User ID: ${user.uid}`;
                    } else {
                        // Sign in anonymously if no user is found
                        await signInAnonymously(auth);
                        userIdSpan.textContent = `User ID: ${auth.currentUser.uid}`;
                    }
                    loadingIndicator.classList.add('hidden');
                    mainContent.classList.remove('hidden');
                    setupRealtimeListener();
                } catch (e) {
                    console.error("Error during authentication: ", e);
                    loadingIndicator.classList.add('hidden');
                    mainContent.classList.remove('hidden');
                    const errorDiv = document.createElement('div');
                    errorDiv.textContent = 'Failed to authenticate. Please try again.';
                    errorDiv.className = 'text-red-500 text-center';
                    mainContent.prepend(errorDiv);
                }
            });

            // Use the provided custom auth token for a seamless sign-in
            if (typeof __initial_auth_token !== 'undefined') {
                signInWithCustomToken(auth, __initial_auth_token).catch((error) => {
                    console.error("Error signing in with custom token: ", error);
                });
            } else {
                 console.log("No custom auth token provided. Awaiting anonymous sign-in.");
            }
        } else {
            console.error("Firebase config is empty. Please ensure it is correctly provided.");
            loadingIndicator.classList.add('hidden');
            mainContent.classList.remove('hidden');
            const errorDiv = document.createElement('div');
            errorDiv.textContent = '';
            errorDiv.className = 'text-red-500 text-center';
            mainContent.prepend(errorDiv);
        }

        

        

        

    </script>
</body>
</html>
<?= import_loading() ?>
<?=import_twal()?>
<?=import_tyrux()?>

<script>
    addEventListener("DOMContentLoaded", function(){

        tyrax.get({
            url: "get/component",
            response: (send)=>{
                if(send.code == 200){
                    $data = send.components;
                    $data.forEach(column => {
                        DOM.add_html("#nstpComponent", `<option value="${column.component_id}">${column.name}</option>`);
                    });
                }
            }
        })

        tyrax.get({
            url: "get/newcampus",
            response: (send)=>{
                if(send.code == 200){
                    $data = send.campus;
                    $data.forEach(column => {
                        DOM.add_html("#campus", `<option value="${column.campus_id}">${column.name}</option>`);
                    });
                }
            }
        })

        registration.addEventListener("submit", function(){
            event.preventDefault();
            $data = DOM.form_data("#registration");
            tyrax.post({
                url: "student/registration",
                request: $data,
                wait: ()=> LOADING.load(true),
                done: ()=> LOADING.load(false),
                response: (send) =>{
                    if(send.code == 300){
                        twal.err({
                            text: send.message
                        })
                    }
                    else if(send.code == 200){
                        twal.ok({
                            text: send.message
                        }).then(()=>location.reload());
                    }
                }
            })
        });

    });
</script>