<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vintechnology</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
    />
  </head>
  <body class="bg-[#f0f0f0] font-sans">
    <header id="home">
      <nav
        class="fixed w-full flex justify-between items-center p-6 bg-[#40513B] z-50"
      >
        <div class="text-xl font-bold text-white">Vintech</div>
        <button id="menu-btn" class="md:hidden text-white">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <ul class="hidden md:flex gap-6 text-white">
          <li><a href="#home" class="hover:text-[#E5D9B6]">Home</a></li>
          <li><a href="#about" class="hover:text-[#E5D9B6]">Tentang</a></li>
          <li>
            <a href="#Portofolio" class="hover:text-[#E5D9B6]">Portofolio</a>
          </li>
          <li><a href="#contact" class="hover:text-[#E5D9B6]">Kontak</a></li>
          <li>
            <a
              href="{{ route('data') }}"
              class="py-1 px-6 bg-[#F5E6C8] text-[#40513B] hover:bg-[#EAD7B1] rounded-lg"
              >Login</a
            >
          </li>
        </ul>
      </nav>
      <div 
        id="mhenu"
        class="hidden fixed top-[55px] left-0 w-full bg-[#40513B] text-white px-6 py-4 md:hidden z-50"
      >
        <ul class="flex flex-col gap-4">
          <li><a href="#home" class="hover:text-[#E5D9B6]">Home</a></li>
          <li><a href="#about" class="hover:text-[#E5D9B6]">Tentang</a></li>
          <li>
            <a href="#Portofolio" class="hover:text-[#E5D9B6]">Portofolio</a>
          </li>
          <li><a href="#contact" class="hover:text-[#E5D9B6]">Kontak</a></li>
          <li><a href="data.html" class="hover:text-[#E5D9B6]">Login</a></li>
        </ul>
      </div>
    </header>
    <section
      id="hero"
      class="bg-[url(/img/hero.jpg)] bg-cover h-[80vh] flex flex-col justify-center items-center text-center px-4"
    >
      <h1 class="text-4xl md:text-6xl font-extrabold text-grey-300 mb-4">
        {{ $hero['title'] }}
      </h1>
      <p class="text-grey-300">
       {{$hero['subtitle']}}
      </p>
      <button
        class="bg-[#628141] hover:bg-[#40513B] text-white px-8 py-3 rounded-lg font-semibold transition mt-3"
      >
        mulai
      </button>
    </section>
    <!-- tentang -->
    <section id="about" class="px-6 py-16 bg-white">
      <div
        class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-start"
      >
        <!-- KONTEN UTAMA -->
        <div>
          <h2 class="text-3xl font-bold mb-4">About Us</h2>
          @foreach ($about['intro'] as $item)
          <p class="text-gray-700 mb-4">
            {{ $item }}
          </p>
          @endforeach
        </div>

        <!-- KONTEN PENDUKUNG -->
        <div class="space-y-6">
          <!-- VISI -->
          <div class="bg-gray-100 p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-2">Visi Kami</h3>
            @foreach ($about['visi'] as $item )
            <p class="text-gray-600 mb-3">
              {{$item}}
            </p>
            @endforeach
          </div>

          <!-- VALUE -->
          <div class="bg-gray-100 p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">Nilai yang Kami Pegang</h3>
            <ul class="space-y-2 text-gray-700">
              @foreach ($about['nilai'] as $item )
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </section>
    <!-- layanan -->
    <section class="px-6 py-16 bg-white">
      <h2 class="text-3xl font-bold text-center mb-10">Layanan</h2>

      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Web Development -->
        @foreach ($services as $item )
          
        <div
          class="bg-white border border-gray-200 p-8 rounded-xl shadow transition hover:shadow-xl hover:-translate-y-1"
        >
          <div
            class="w-12 h-12 mb-4 flex items-center justify-center rounded-lg bg-{{ $item['color'] }}-100 text-{{ $item['color'] }}-600"
          >
            {{!!$item['icon']!!}}
          </div>
          <h3 class="text-xl font-semibold mb-2">{{ $item['title'] }}</h3>
          <p class="text-gray-600">
            {{$item['subtitle']}}
          </p>
        </div>
        @endforeach
      </div>
    </section>

    <!-- Portofolio -->
<section id="portfolio" class="px-6 py-16 bg-gray-100">

        <h2 class="text-3xl font-bold text-center mb-10">

            Portfolio Kami

        </h2>


        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">


            @foreach ($portofolios as $item)

                <a href="{{ route('project_show', ['slug' => $item['slug']]) }}" class="bg-white rounded-xl shadow overflow-hidden transition hover:shadow-xl hover:-translate-y-1 block">


                    <!-- Thumbnail -->

                    <img src="{{$item['thumbnail'] }}"

                        alt="{{ $item['title'] }}"

                        class="w-full h-48 object-cover">


                    <!-- Content -->

                    <div class="p-6">

                        <h3 class="text-xl font-semibold mb-2">

                            {{ $item['title'] }}

                        </h3>


                        <p class="text-gray-600 mb-3">

                            {{ $item['short_description'] }}

                        </p>


                        <p class="text-sm text-gray-500">

                            Tech:

                            {{ implode(', ', $item['tech_stack']) }}

                        </p>

                    </div>


                </a>

            @endforeach


        </div>

    </section>
    <!-- kontak -->
    <section id="contact" class="px-6 py-16 bg-white">
      <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-center mb-4">Hubungi</h2>
        <p class="text-center text-gray-600 mb-10">5
          Punya project atau pertanyaan? Jangan ragu untuk menghubungi saya!
        </p>

        <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
          <div class="grid md:grid-cols-2 gap-8">
            <!-- Contact Info -->
            <div class="space-y-6">
              <h3 class="text-2xl font-semibold mb-6">Info Kontak</h3>

              <div class="flex items-start gap-4">
                <div
                  class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6 text-blue-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                    />
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Nama</p>
                  <p class="text-gray-600">Vintech</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div
                  class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6 text-green-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                    />
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">No. Telepon</p>
                  <p class="text-gray-600">112</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div
                  class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6 text-purple-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                    />
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Email</p>
                  <p class="text-gray-600">Vintech@mail.com</p>
                </div>
              </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white p-6 rounded-xl shadow">
              <h3 class="text-xl font-semibold mb-4">Kirim Pesan</h3>
              <form
                class="space-y-4"
                name="form"
                onsubmit="return validateForm()"
                method="post"
              >
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2"
                    >Nama</label
                  >
                  <input
                    name="name"
                    type="text"
                    placeholder="Masukkan nama Anda"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2"
                    >Email</label
                  >
                  <input
                    name="email"
                    type="email"
                    placeholder="email@example.com"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2"
                    >No. Telepon</label
                  >
                  <input
                    name="tel"
                    type="tel"
                    placeholder="+62 858-xxxx-xxxx"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2"
                    >Pesan</label
                  >
                  <textarea
                    name="pesan"
                    rows="4"
                    placeholder="Tulis pesan Anda di sini..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                  ></textarea>
                </div>

                <button
                  type="submit"
                  class="w-full bg-[#628141] text-white py-3 rounded-lg hover:bg-[#40513B] transition font-semibold"
                >
                  Kirim Pesan
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <footer class="bg-[#40513B] text-white text-center p-6">
      <p>&copy; 2026 hebat, semua hak dilindugi.</p>
    </footer>
    <script>
      function validateForm() {
        let name = document.forms["form"]["name"].value;
        let email = document.forms["form"]["email"].value;
        let tel = document.forms["form"]["tel"].value;
        let pesan = document.forms["form"]["pesan"].value;
        if (name == "") {
          alert("kolom nama harus diisi");
          return false;
        }
        if (email == "") {
          alert("kolom Email harus diisi");
          return false;
        }
        if (tel == "") {
          alert("kolom No.Telepon harus diisi");
          return false;
        }
        if (pesan == "") {
          alert("kolom pesan harus diisi");
          return false;
        }
      }
      const btn = document.getElementById("menu-btn");
      const menu = document.getElementById("mhenu");

      btn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
      });

      document.forms["form"].addEventListener("submit", function (e) {
        if (validateForm() === false) {
          e.preventDefault();
          return;
        }

        e.preventDefault();

        const nama = document.forms["form"]["name"].value;
        const email = document.forms["form"]["email"].value;
        const telepon = document.forms["form"]["tel"].value;
        const pesan = document.forms["form"].querySelector("textarea").value;

        const data = { 
          nama: nama,
          email: email,
          telepon: telepon,
          pesan: pesan,
        };

        let listData = JSON.parse(localStorage.getItem("pesan")) || [];
        listData.push(data);
        localStorage.setItem("pesan", JSON.stringify(listData));

        document.forms["form"].reset();
      });
    </script>
  </body>
</html>
