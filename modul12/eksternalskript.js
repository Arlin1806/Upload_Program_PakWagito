function greetUser() {
  let name = prompt("Siapa namamu?");
  if (name) {
    alert("Selamat datang, " + name + "!");
  } else {
    alert("Halo, pengguna misterius!");
  }
}