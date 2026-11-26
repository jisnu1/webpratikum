document.addEventListener('DOMContentLoaded', () => {
  const menuToggleBtn = document.getElementById('menu-toggle');
  const navMenu = document.getElementById('nav-menu');
  const menuIconOpen = document.getElementById('menu-icon-open');
  const menuIconClose = document.getElementById('menu-icon-close');

  if (menuToggleBtn && navMenu) {
    menuToggleBtn.addEventListener('click', () => {
      const isExpanded = menuToggleBtn.getAttribute('aria-expanded') === 'true';
      const shouldOpen = !isExpanded;

      menuToggleBtn.setAttribute('aria-expanded', String(shouldOpen));

      if (shouldOpen) {
        navMenu.classList.remove('hidden');
        navMenu.classList.add('flex');
        if (menuIconOpen) menuIconOpen.classList.add('hidden');
        if (menuIconClose) menuIconClose.classList.remove('hidden');
      } else {
        navMenu.classList.add('hidden');
        navMenu.classList.remove('flex');
        if (menuIconOpen) menuIconOpen.classList.remove('hidden');
        if (menuIconClose) menuIconClose.classList.add('hidden');
      }
    });

    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 640) { 
          navMenu.classList.add('hidden');
          navMenu.classList.remove('flex');
          menuToggleBtn.setAttribute('aria-expanded', 'false');
          if (menuIconOpen) menuIconOpen.classList.remove('hidden');
          if (menuIconClose) menuIconClose.classList.add('hidden');
        }
      });
    });
  }

 
  const loginForm = document.getElementById('login-form');
  const inputNama = document.getElementById('input-nama');
  const inputPassword = document.getElementById('input-password');
  const errorNama = document.getElementById('error-nama');
  const errorPassword = document.getElementById('error-password');
  const formSuccessAlert = document.getElementById('form-success-alert');

  function showError(inputElement, errorElement, message) {
    if (!inputElement || !errorElement) return;
    inputElement.classList.add('border-red-500', 'bg-red-50/50', 'ring-2', 'ring-red-200');
    inputElement.classList.remove('border-gray-300', 'border-black');
    errorElement.textContent = message;
    errorElement.classList.remove('hidden');
  }

  function clearError(inputElement, errorElement) {
    if (!inputElement || !errorElement) return;
    inputElement.classList.remove('border-red-500', 'bg-red-50/50', 'ring-2', 'ring-red-200');
    inputElement.classList.add('border-gray-300');
    errorElement.textContent = '';
    errorElement.classList.add('hidden');
  }

  function validateNama() {
    if (!inputNama) return true;
    const value = inputNama.value.trim();

    if (value === '') {
      showError(inputNama, errorNama, 'Nama / Username wajib diisi, tidak boleh kosong!');
      return false;
    }

    if (value.length < 3) {
      showError(inputNama, errorNama, 'Nama minimal terdiri dari 3 karakter!');
      return false;
    }

    const nameRegex = /^[a-zA-Z0-9 _-]+$/;
    if (!nameRegex.test(value)) {
      showError(inputNama, errorNama, ' Format nama hanya boleh berupa huruf, angka, dan spasi!');
      return false;
    }

    clearError(inputNama, errorNama);
    return true;
  }

  function validatePassword() {
    if (!inputPassword) return true;
    const value = inputPassword.value;

    if (value === '') {
      showError(inputPassword, errorPassword, ' Password wajib diisi, tidak boleh kosong!');
      return false;
    }

    if (value.length < 6) {
      showError(inputPassword, errorPassword, ' Password minimal harus 6 karakter!');
      return false;
    }

    clearError(inputPassword, errorPassword);
    return true;
  }

  if (inputNama) {
    inputNama.addEventListener('input', () => {
      if (inputNama.value.trim() !== '') {
        validateNama();
      } else {
        clearError(inputNama, errorNama);
      }
    });

    inputNama.addEventListener('blur', validateNama);
  }

  if (inputPassword) {
    inputPassword.addEventListener('input', () => {
      if (inputPassword.value !== '') {
        validatePassword();
      } else {
        clearError(inputPassword, errorPassword);
      }
    });

    inputPassword.addEventListener('blur', validatePassword);
  }

  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();

      if (formSuccessAlert) {
        formSuccessAlert.classList.add('hidden');
      }

      const isNamaValid = validateNama();
      const isPasswordValid = validatePassword();

      if (isNamaValid && isPasswordValid) {
        const submittedName = inputNama.value.trim();

        if (formSuccessAlert) {
          formSuccessAlert.innerHTML = `
            <div class="flex items-center gap-2">
              <span class="text-xl">🎉</span>
              <div>
                <p class="font-bold text-green-800">Login Berhasil!</p>
                <p class="text-xs text-green-700">Selamat datang kembali, <strong>${escapeHtml(submittedName)}</strong>.</p>
              </div>
            </div>
          `;
          formSuccessAlert.classList.remove('hidden');
          formSuccessAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        loginForm.reset();
        clearError(inputNama, errorNama);
        clearError(inputPassword, errorPassword);
      } else {
        if (!isNamaValid && inputNama) {
          inputNama.focus();
        } else if (!isPasswordValid && inputPassword) {
          inputPassword.focus();
        }
      }
    });
  }

  function escapeHtml(string) {
    const div = document.createElement('div');
    div.innerText = string;
    return div.innerHTML;
  }
});
