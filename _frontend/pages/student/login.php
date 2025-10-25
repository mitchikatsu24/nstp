<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-sm">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Login</h1>
            <p class="text-gray-500 mt-2">Sign in to your account</p>
        </div>

        <form id="loginForm" class="space-y-6">
            <!-- Gmail Address Input -->
            <div>
                <label for="gmail" class="block text-sm font-medium text-gray-700">Gmail Address</label>
                <div class="mt-1">
                    <input id="gmail" name="gmail" type="email" autocomplete="email"  class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="yourname@gmail.com">
                </div>
            </div>

            <!-- Password Input -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1">
                    <input id="password" name="password" type="password" autocomplete="current-password"  class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="••••••••">
                </div>
            </div>

            <!-- Validation Message Area -->
            <div id="message" class="text-center text-sm font-medium text-red-600 hidden"></div>

            <!-- Login Button -->
            <div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Sign in
                </button>
            </div>
        </form>
    </div>

   
</body>
</html>

<?=import_paths()?>
<?=import_tyrux()?>
<?=import_packages("ctr", "twal")?>

<script>
    addEventListener("DOMContentLoaded", function(){
        loginForm.addEventListener("submit", function(){
            event.preventDefault();
            $data = CTR.form_data("#loginForm");

            tyrax.post({
                url: "student/loginpage",
                request: $data,
                response: (send)=>{
                    if(send.code == 200){
                        localStorage.setItem("id", send.data.id);
                        twal.ok({
                            text: send.message
                        }).then(()=>location.href = PATH.page("student/student_main"));
                    }else if(send.code == 300){
                        twal.err({
                            text: send.message
                        })
                    }
                }
            })
        });
    });
</script>