let a;
function pass(){
    if(a == 0){
        document.getElementById("pass").type = "password";
        a = 1;
    } else {
        document.getElementById("pass").type = "text";
        a = 0
    }
}