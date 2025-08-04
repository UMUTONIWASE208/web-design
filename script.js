function validateForm() {
  let name = document.forms["internForm"]["name"].value;
  let email = document.forms["internForm"]["email"].value;
  let position = document.forms["internForm"]["position"].value;

  if (name === "" || email === "" || position === "") {
    alert("Please fill out all fields.");
    return false;
  }

  if (!email.includes("@") || !email.includes(".")) {
    alert("Please enter a valid email address.");
    return false;
  }

  return true; // If everything is okay
}

