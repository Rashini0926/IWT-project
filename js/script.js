const allStar = document.querySelectorAll('.rating .star'); // Fixed selector

allStar.forEach((item, idx) => {
    item.addEventListener('click', function() {
        allStar.forEach(i=> {
            i.classList.replace('bxs-star', 'bx-star')
        })
        for (let i = 0; i < allStar.length; i++) {
            if (i <= idx) {
                allStar[i].classList.replace('bx-star', 'bxs-star'); // Removed extra space
            } 
        }

    });
}); 


function loadData(name) {
    if (name == "btn1") {
        document.getElementById("para1").innerHTML = "Single Room.";
        document.getElementById("img1").src = "img/single.jpg";
        //document.getElementById("link1").innerHTML = "Learn More";
        }
        
    else if (name == "btn2") {
        document.getElementById("para1").innerHTML = "Deluxe Room";
        document.getElementById("img1").src = "img/deluex.jpg";
        //document.getElementById("link1").innerHTML = "Learn More";
        
    } 
    /*else if (name == "btn3") {
        document.getElementById("para1").innerHTML = "Family Room";
        document.getElementById("img1").src = "img/family.jpg";
        document.getElementById("link1").innerHTML = "Learn More";*/
        
    
    else {
        alert("Invalid!!");
    }
}


