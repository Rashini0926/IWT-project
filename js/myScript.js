document.write(Date());

function LoadData(name)
{
	if (name=="btn1")
	{
		document.getElementById("para").innerHTML = "This is first button";
		document.getElementById("img1").src="image/iph.jfif"
	}
	else if (name == "btn2")
	{
		document.getElementById("para").innerHTML = "This is second button";
		document.getElementById("img1").src="image/noph.jfif"
	}
	else 
	{
		alert("Invalid");
	}
}

function priceForLoop()/* change the onclick to this in news.html*/
{
	var phone = ["Iphone_XS=$1000","iphone_XR=$1200","Phone_X3d = $1500"];
	
	for (i=0,len=phone.length,list="list of average prices for phones <br>";i<len;i++)
	{
		list += phone[i] + "<br>";
		
	}
	
	document.getElementById("img1").src="image/bimg.jfif";
	document.getElementById("para").innerHTML = list;
}
 function priceForInLoop()
{
	var phone = [];
	phone["phone_xs"] = "Rs 100/=";
	phone["phone_xR"] = "Rs 1200/=";
	phone["Phone_X3d"] = "Rs 1500/=";
	
	var list="list of average prices for phones <br>";
	for (var item in phone)
	{
		list += item + " : " + phone[item] + "<br>";
	}
	
	document.getElementById("img1").src="image/img3.png";
	document.getElementById("para").innerHTML = list;
}
function priceHigher()
{
	var phone = [];
	phone["phone_xs"] = 100;
	phone["phone_xR"] = 1200;
	phone["Phone_X3d"] = 1500;
	
	var list="list of average prices for phones <br>";
	for (var item in phone)
	{
		if (phone[item] > 1000)
		{
			list += item + " : " + phone[item] + "<br>";
		}
		
	}
	
	document.getElementById("img1").src="image/iph.jfif";
	document.getElementById("para").innerHTML = list;
}
function pricelower()
{
	var phone = [];
	phone["phone_xs"] = 100;
	phone["phone_xR"] = 1200;
	phone["Phone_X3d"] = 1500;
	
	var list="list of average prices for phones <br>";
	for (var item in phone)
	{
		if (phone[item] < 1000)
		{
			list += item + " : " + phone[item] + "<br>";
		}
		
	}
	
	document.getElementById("img1").src="image/noph.jfif";
	document.getElementById("para").innerHTML = list;
}

function checkPassword() 
{
    if (document.getElementById("pwd").value != document.getElementById("pwd2").value) 
	{
        alert("Password Mismatch!");
        return false; 
    } 
	else 
	{
        alert("Success");
        return true; 
    }
}

function enableButton() 
{
    if (document.getElementById("checkb").checked) 
	{
        document.getElementById("id12").disabled = false;
    } 
	else 
	{
        document.getElementById("id12").disabled = true;
    }
}
