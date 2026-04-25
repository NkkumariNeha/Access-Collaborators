<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Special Offer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== BODY ===== */
body{
    margin:0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:#f8f9fa;   /* white/light background */
}

/* ===== OVERLAY (NOT FULL BLACK) ===== */
.offer-popup{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45); /* soft overlay */
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

/* ===== POPUP CARD ===== */
.offer-box{
    background:linear-gradient(135deg,#ffffff,#f1f5ff);
    width:92%;
    max-width:460px;
    padding:32px 26px;
    border-radius:18px;
    text-align:center;
    position:relative;
    box-shadow:0 25px 60px rgba(0,0,0,0.25);
    animation:pop 0.5s ease;
}

/* ===== CLOSE ===== */
.close-btn{
    position:absolute;
    top:14px;
    right:18px;
    font-size:26px;
    cursor:pointer;
    color:#444;
}

/* ===== HEADING ===== */
.offer-box h2{
    font-size:28px;
    margin-bottom:8px;
    color:#1d3557;
}

.offer-box h2 span{
    color:#e63946;
}

/* ===== SUB TEXT ===== */
.sub-text{
    font-size:15px;
    color:#555;
    margin-bottom:20px;
}

/* ===== OFFER CARDS ===== */
.offer-item{
    background:#ffffff;
    border-radius:14px;
    padding:18px;
    margin-bottom:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

.offer-item i{
    font-size:26px;
    color:#457b9d;
    margin-bottom:6px;
}

.offer-item p{
    margin:6px 0;
    font-size:18px;
    font-weight:600;
}

.discount{
    display:inline-block;
    margin-top:5px;
    font-size:24px;
    font-weight:700;
    color:#2a9d8f;
}

.discount.pro{
    color:#e63946;
}

/* ===== BUTTON ===== */
.offer-btn{
    display:inline-block;
    margin-top:18px;
    padding:13px 30px;
    background:linear-gradient(135deg,#1d3557,#457b9d);
    color:#fff;
    text-decoration:none;
    border-radius:30px;
    font-size:16px;
    box-shadow:0 10px 20px rgba(29,53,87,0.4);
    transition:0.3s;
}

.offer-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 25px rgba(29,53,87,0.55);
}

/* ===== ANIMATION ===== */
@keyframes pop{
    from{transform:scale(0.7);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

/* ===== MOBILE ===== */
@media(max-width:480px){
    .offer-box h2{font-size:24px;}
}
</style>
</head>

<body>

<!-- POPUP -->
<div id="offerPopup" class="offer-popup">
    <div class="offer-box">
        <span class="close-btn" onclick="closeOffer()">×</span>

        <h2>🎉 Mega <span>Course Offer</span></h2>
        <div class="sub-text">Limited time admission discount</div>

        <div class="offer-item">
            <i class="fas fa-industry"></i>
            <p>Industrial Courses</p>
            <div class="discount">30% OFF</div>
        </div>

        <div class="offer-item">
            <i class="fas fa-user-tie"></i>
            <p>Professional Courses</p>
            <div class="discount pro">45% OFF</div>
        </div>

        <a href="courses" class="offer-btn">
            <i class="fas fa-arrow-right"></i> Enroll Now
        </a>
    </div>
</div>

<script>
function closeOffer(){
    document.getElementById("offerPopup").style.display="none";
}

window.onload=function(){
    setTimeout(()=>{
        document.getElementById("offerPopup").style.display="flex";
    },900);
};
</script>

</body>
</html>
