let darkMode = false;

if (localStorage.getItem("dark-mode") != null) darkMode = localStorage.getItem("dark-mode") == "true";

function switchDarkMode() {
  // set body vairable
  document.body.dataset.bsTheme = darkMode ? "dark" : "light";

  // set logo
  const logoLight = document.getElementById('logo-light');
  const logoDark = document.getElementById('logo-dark');
  if (darkMode) {
    logoLight.style.display = 'none';
    logoDark.style.display = 'block';
  } else {
    logoLight.style.display = 'block';
    logoDark.style.display = 'none';
  }

  // set icon switcher
  for (const switchElement of document.getElementsByClassName("switch-mode")) {
    switchElement.innerHTML = darkMode ? '<i class="far fa-sun"></i>' : '<i class="far fa-moon"></i>';
  }

  // save to localStorage
  localStorage.setItem("dark-mode", darkMode);
  if (darkMode) localStorage.setItem("theme", 'dark-theme');
  else localStorage.setItem("theme", 'light-theme');

  // set theme website
  $('meta[name=theme-color]').attr('content', darkMode ? '#000000' : '#1A3151');

  // switch mode
  darkMode = !darkMode;
}

// set action button switcher
for (const switchElement of document.getElementsByClassName("switch-mode")) {
  switchElement.addEventListener("click", switchDarkMode);
}
switchDarkMode();
