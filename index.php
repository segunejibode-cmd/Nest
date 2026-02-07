<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=Edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>HTML</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  
  <nav class="nav">
    <div class="logo">
      <img src="svg/icons/BackgroundEraser_20260125_204322678.png" <span>DAYSPRING</span>
    </div>
    <ul>
      <li>
        <a href="#">
          <span>HOME</span>
        </a>
      </li>
      <li class="sub-menu-trigger">
        <button id="arrow" onclick=arrowChange(this)>
          <span>CONTENT</span>
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f">
            <path d="M480-360 280-560h400L480-360Z" />
          </svg>
        </button>
           <ul id="subMenu">
             
          <li>
            <a href="index.html">E-LIBRARY</a>
          </li>
        
          <li>
            <a href="#">GALLERY</a>
          </li>
      
          <li>
            <a href="#">LIVE STREAM</a>
          </li>
        </ul>
      </li>
  
      <li>
        <a href="#">
          <span>ABOUT US</span>
        </a>
      </li>
    </ul>
    
    <a class="login" href="login.html">LOGIN</a>
  </nav>
  
  
  
  <script src="main.js"></script>
</body>

</html>