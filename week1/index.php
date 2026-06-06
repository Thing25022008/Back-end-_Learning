<?php
    $name   = "Sen Thing";
    $skill  = "PHP Developer";
    $age    = 20;
    $email  = "thing493@gmail.com";
    $phone  = "089959435";
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ViewCard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container{
            width: 500px;
            height: 500px;
            border-radius: 20px;
            background-color: #f5f5f5;
             box-shadow: 0 10px 25px rgba(0,0,0,0.15);

            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s;
         
        }
        .container:hover{
          transform: translateY(-5px);;
        }
        .card{
          width: 100%;
          height: 60%;
          background-color: blue;
          border-radius: 20px 20px 0px 0px;

          flex-direction: column;
          display: flex;
          justify-content: center;
          align-items: center;
        }
        img{

          width: 120px;
          height: 120px;
          border-radius: 50%;
          object-fit: cover;
          margin-top: 20px;
          border: 4px solid white;
          
        }
        .btn{
          
          border: none;
          width: 90%;
          border-radius: 30px;
          transition: 0.3s;
          text-align: center;

          display: block;
          margin: 20px auto;
          cursor: pointer;
        }
        .btn:hover{
          background-color: green;
          transform: translateY(-5px);
        }
        .name{
          padding-top: 20px;
          color: white;
        }
        .skill{
          color: white;
        }
        .info{
          
          width: 100%;
          padding: 20px 40px;
          line-height: 1.8;
        }
        
    </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
              <img src="https://i.pinimg.com/736x/ff/be/e8/ffbee86038822a5d9619c00b51c120e2.jpg" alt="">
              <h1 class="name"><?= $name ?></h1>
              <p class="skill"><?= $skill ?></p>
            </div>
           <div class="info">
            <p>Age : <?= $age ?></p>
            <p>Email : <?= $email ?></p>
            <p>phone : <?= $phone ?></p>
           </div>
        <button class="btn btn-primary">View Profile</button>
        </div>
    </body>
    </html>