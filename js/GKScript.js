//login alert
function login(){
    alert('Welcome to Crown Inn hotel');
}
//update alert
function update(){
    alert('Update Successfully');
}
//add new
function Reservation(){
    alert('Reservation Successfully');
}
//change images
var i = 0;
var images = [];
var time = 3000;

images[0] = "images/001.jpg";
images[1] = "images/002.jpg";

function changeImg(){
    document.slide.src = images[i];

    if(i<images.length - 1){
        i++;
    }
    else{
        i = 0;
    }
    setTimeout("changeImg()" , time);
    }
window.onload = changeImg;

//link Reservation Details page
function goToLink(link){
    document.write(link.value);
    location.href = link.value;  
}
