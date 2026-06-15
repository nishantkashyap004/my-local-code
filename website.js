function register() {
  var userphone = $("#phone").val();
  var userpass = $("#pwd").val();
  var userconpass = $("#conpwd").val();
  if (!userphone == "" && !userpass == "" && !userconpass == "") {
    if (userpass == userconpass) {
      $.post(
        "insertdata.php",
        {
          action: "register",
          phone: userphone,
          password: userpass,
        },
        function (data) {
          alert(data);
          if (data == 1) {
            window.location.href = "login.php";
          } else if (data == 11) {
            window.location.href='./login.php';
          } else if (data == "register Error") {
            alert(data);
          } 
        }
      );
    } else {
      alert("please check your password");
    }
  } else {
    alert("please fill form");
  }

  //   if (!userphone == " " && !userpass == " " && !userconpass == " ") {
  //     alert("please Fill Form");z
  //   }

  //   // alert (userphone + " and " + userpass + " and " + userconpass);
  //   // alert(userphone);
}


// Login ---------------------------------------------------------->
 function login(){
  var userLoginphone = $("#phone").val();
  var userLoginpass = $("#pwd").val();
  
  if(!userLoginpass == "" &&  !userLoginphone==""){
    $.post('insertdata.php',{
      action:"loginUser",
      loginphone:userLoginphone,
      loginpwd:userLoginpass
    }
    ,function(data){
      alert(data );
      if(data == 2){
        window.location.href='userprofile.php';
      }else if(data == 0){
        window.location.href='./register.php';
      }else{
        alert(data);
      }

    });
    // alert(userphone + "and" + userpass);

  }else{
    alert("please Fill form");
  }
  
 }
//  <---------------- logout ----------------------- logout ---------------------------->
// function logout(){
//   alert("i am wrk");
//   $.post('insertdata.php',{
//     action: "userlogout"
//   },function (data){
//     alert(data);
//   })

// } 
// function check() {
// }
