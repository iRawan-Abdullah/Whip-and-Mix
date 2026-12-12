function validateForm1() {
     var name = document.getElementById('name').value.trim();
     var email = document.getElementById('email').value.trim();
     var password = document.getElementById('password').value.trim();
     var cpassword = document.getElementById('cpassword').value.trim();


     document.getElementById('nameError').innerText = "";
     document.getElementById('emailError').innerText = "";
     document.getElementById('passwordError').innerText = "";
     document.getElementById('cpasswordError').innerText = "";


     var isValid = true;


       if (name === '') {
       document.getElementById('nameError').innerText = 'Please enter your name.';
       isValid = false;
    }


       if (email === '') {
       document.getElementById('emailError').innerText = 'Please enter your email.';
       isValid = false;
    }


       if (password === '') {
       document.getElementById('passwordError').innerText = 'Please enter a password.';
       isValid = false;
    }
       if (cpassword === '') {
       document.getElementById('cpasswordError').innerText = 'Please confirm your password.';
       isValid = false;
    } else if (password !== cpassword) {
       document.getElementById('cpasswordError').innerText = 'Passwords do not match.';
       isValid = false;
    }


       if (isValid) {
        alert('Registration successful!');
    }


     return isValid;
  }


          function validateForm2() {
  var username = document.getElementById('username').value.trim();
  var password = document.getElementById('password').value.trim();
  document.getElementById('usernameError').innerText="";
   document.getElementById('passwordError').innerText ="";


   if (username === '' && password === '') {
     document.getElementById('usernameError').innerText = 'Please enter username';
     document.getElementById('passwordError').innerText = 'Please enter password';
     return false;
  }
   else if (username === '') {
     document.getElementById('usernameError').innerText = 'Please enter username';
     return false;
  }
   else if (password === '') {
     document.getElementById('passwordError').innerText = 'Please enter password';
     return false;
  }


  else{
     alert('LoggedIn')
  }


   return true;
}


function darkFunction() {
  var element = document.body;
  element.classList.toggle("night-mode");
}
function butClick(){
darkFunction()}


function zoomImg(y) {
 y.style.height = "400px";
 y.style.width = "400px";
}


function normalImg(y) {
 y.style.height = "200px";
 y.style.width = "200px";
}


function bigger(y) {
 y.style.height = "400px";
 y.style.width = "400px";
}


function norm(y) {
 y.style.height = "300px";
 y.style.width = "300px";
}
