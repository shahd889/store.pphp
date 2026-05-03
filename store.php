<?php
$storeItems = [
    ["icon"=>"🎮","title"=>"Game Licenses","desc"=>"Explore and purchase game licenses."],
    ["icon"=>"⚔️","title"=>"In-Game Content","desc"=>"Browse and buy skins, characters, and packs."],
    ["icon"=>"🛍️","title"=>"Gear & Merch","desc"=>"Order physical gaming gear and merchandise."]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nexia Store</title>

<style>
body{
margin:0;
font-family: Arial, Helvetica, sans-serif;
background: radial-gradient(circle at top,#3a0066,#140024);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
overflow:hidden;
}

body::before{
content:"";
position:absolute;
width:100%;
height:100%;
background-image:
radial-gradient(2px 2px at 20% 30%,white,transparent),
radial-gradient(2px 2px at 70% 60%,white,transparent),
radial-gradient(2px 2px at 40% 80%,white,transparent),
radial-gradient(2px 2px at 90% 20%,white,transparent);
opacity:0.4;
}

.phone{
width:330px;
padding:20px;
border-radius:30px;
background: linear-gradient(180deg,#3b0066,#7b00c9);
box-shadow:0 0 30px rgba(140,0,255,0.6);
position:relative;
z-index:1;
}

.logo{
text-align:center;
margin-bottom:5px;
letter-spacing:3px;
font-weight:bold;
}

h1{
text-align:center;
font-size:18px;
margin-bottom:15px;
opacity:0.9;
}

.search{
width:100%;
padding:12px;
border:none;
border-radius:20px;
background:rgba(255,255,255,0.15);
color:white;
margin-bottom:15px;
outline:none;
}

.card{
background:rgba(255,255,255,0.10);
padding:15px;
border-radius:20px;
margin-bottom:15px;
backdrop-filter: blur(15px);
box-shadow:0 0 15px rgba(255,255,255,0.15);
}

.icon{
font-size:20px;
margin-bottom:5px;
}
</style>

</head>

<body>

<div class="phone">

<h2 class="logo">NEXIA</h2>
<h1>STORE FRONTPAGE</h1>

<input type="text" placeholder="Search games, skins, DLC..." class="search">

<?php foreach($storeItems as $item){ ?>
<div class="card">
<div class="icon"><?php echo $item["icon"]; ?></div>
<h3><?php echo $item["title"]; ?></h3>
<p><?php echo $item["desc"]; ?></p>
</div>
<?php } ?>

</div>

</body>
</html>