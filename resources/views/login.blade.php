<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>login</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-[#f0f0f0] font-sans scroll-smooth">
    <div class="min-h-screen flex justify-center items-center">
      <div class="box-border bg-white p-6 rounded-xl shadow w-full max-w-lg">
        <form
          action=""
          method="post"
          onsubmit="return validasiLogin();"
          class="space-y-4"
        >
          <h2 class="text-center font-bold text-2xl">Login</h2>
          <div>
            <label
              for="username"
              class="font-medium text-gray-700 text-sm block mb-2"
              >Username</label
            >
            <input
              type="text"
              id="username"
              name="username"
              placeholder="masukan nama anda"
              class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition w-full"
            />
            <p id="error-username" class="text-red-500 text-sm mt-1 hidden">
              Username wajib diisi
            </p>
          </div>
          <div>
            <label
              for="Password"
              class="block mb-2 text-sm font-medium text-gray-700"
              >Password</label
            >
            <input
              type="password"
              id="password"
              name="password"
              placeholder="masukan password"
              class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition w-full"
            />
            <p id="error-password" class="text-red-500 text-sm mt-1 hidden">
              Password wajib diisi
            </p>
          </div>
          <button
            type="submit"
            class="w-full bg-[#628141] py-1 px-6 rounded text-white hover:bg-[#40513B] transition font-semibold"
          >
            Login
          </button>
          <a
            href="{{ route ('index') }}"
            class="block w-full text-center border border-gray-400 py-1 px-6 rounded text-gray-700 hover:bg-gray-100 transition font-semibold"
          >
            Back
          </a>
        </form>
      </div>
    </div>
    <script>
      function validasiLogin() {
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();

        // data akun (bisa ditambah nanti)
        const users = [
          {
            username: "admin",
            password: "123",
          },
        ];

        // cek user
        const foundUser = users.find(
          (user) => user.username === username && user.password === password,
        );

        if (foundUser) {
          // data login disimpan sebagai object
          const authData = {
            isLogin: true,
            user: {
              username: foundUser.username,
            },  
            loginTime: new Date().toISOString(),
          };

          localStorage.setItem("auth", JSON.stringify(authData));

          window.location.href = "{{ route ('data') }}";
          return false;
        } else {
          alert("Username atau Password salah!");
          return false;
        }
      }
    </script>
  </body>
</html>
