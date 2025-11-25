<div class="justify-center flex items-center h-screen">
  @include('components.partials.alert.sukses')
  @include('components.partials.alert.gagal')
    <div class="mt-7 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-neutral-900 dark:border-neutral-700 w-[40%]">
        <div class="p-4 sm:p-7">
          <div class="flex flex-col">
             <div class="w-full flex justify-center p-5">
                <img src="{{ asset('images/logo.png') }}" alt="" class="w-[50%]">
             </div>
            <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Login</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">Yuk, Login dan Temukan Kost Terbaik di Telkom!</p>
          </div>
          <form id="current-form" class="py-10" wire:submit.prevent="login">
            <div class="grid gap-y-4">
              <div>
                <label for="email" class="block text-sm mb-2 dark:text-white">Email</label>
                <div class="relative">
                  <input placeholder="Masukkan email" type="text" id="email" wire:model="email" class="border py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-200 focus:ring-primary-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" aria-describedby="email-error">
                </div>
              </div>
              <div>
                <div class="flex justify-between items-center">
                  <label for="password" class="block text-sm mb-2 dark:text-white">Password</label>
                </div>
                <div class="relative">
                  <input placeholder="Masukkan password" type="password" id="password" wire:model="password" class="border py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-200 focus:ring-primary-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" aria-describedby="password-error">
                  <svg onclick="changeHidden()" class="w-5 h-5 cursor-pointer absolute top-1/2 -translate-y-1/2 right-5" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.8017 10.5L17.5 14.1867V14C17.5 13.0717 17.1313 12.1815 16.4749 11.5251C15.8185 10.8687 14.9283 10.5 14 10.5H13.8017ZM8.78501 11.4333L10.5933 13.2417C10.535 13.4867 10.5 13.7317 10.5 14C10.5 14.9283 10.8688 15.8185 11.5251 16.4749C12.1815 17.1313 13.0717 17.5 14 17.5C14.2567 17.5 14.5133 17.465 14.7583 17.4067L16.5667 19.215C15.785 19.6 14.9217 19.8333 14 19.8333C12.4529 19.8333 10.9692 19.2188 9.87522 18.1248C8.78125 17.0308 8.16667 15.5471 8.16667 14C8.16667 13.0783 8.4 12.215 8.78501 11.4333ZM2.33334 4.98167L4.99334 7.64167L5.51834 8.16667C3.59334 9.68333 2.07667 11.6667 1.16667 14C3.185 19.1217 8.16667 22.75 14 22.75C15.8083 22.75 17.535 22.4 19.11 21.77L19.6117 22.26L23.0183 25.6667L24.5 24.185L3.81501 3.5M14 8.16667C15.5471 8.16667 17.0308 8.78125 18.1248 9.87521C19.2188 10.9692 19.8333 12.4529 19.8333 14C19.8333 14.7467 19.6817 15.47 19.4133 16.1233L22.8317 19.5417C24.5817 18.0833 25.9817 16.17 26.8333 14C24.815 8.87833 19.8333 5.25 14 5.25C12.3667 5.25 10.8033 5.54167 9.33334 6.06667L11.865 8.575C12.53 8.31833 13.2417 8.16667 14 8.16667Z" fill="black"/>
                </svg>
                </div>
              </div>
              <button type="submit" class="w-full mt-5 py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Login</button>
            </div>
          </form>
          </div>
        </div>
      </div>
</div>
<script>
  function changeHidden(){
      const password = document.querySelector('#current-form #password');
      if(password.type == 'text') {
          password.setAttribute('type','password');
      } else if(password.type == 'password') {
          password.setAttribute('type','text');
      }
  }
</script>