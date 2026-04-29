<?php
echo "
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: white;
            color: black;
        }

        header {
            background-color: white;
            color: white;
            text-align: center;
            padding: 0;
            margin: auto;
            display: flex; 
            justify-content: center;
            align-items: center; 
            height: 150px; 
        }

        header img {
            max-width: 300px;
            height: auto;
            display: block;
        }

        nav {
            display: flex;
            justify-content: center; 
            align-items: center;
            padding: 10px 20px;
            background-color: #f9f9f9;
        }

        nav div {
            display: flex; 
            align-items: center;
        }

        nav a {
            margin: 0 20px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        nav a:hover {
            color: #333;
        }

        .login-signup {
            background-color: #085E55; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 5px; 
            margin-left: 10px; 
            transition: background-color 0.3s ease; 
        }

        .login-signup:hover {
            background-color: #ECE057;
            color: black;
        }

        .login-signup-forms form {
            background-color: #f9f9f9;
            border-radius: 10px; 
            justify-self: center;
            max-width: 800px;
            padding: 40px 60px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
        }

        form input[type='text'], form input[type='password'] {
            border-radius: 5px; 
            border: 1px solid gray; 
            padding: 5px;
        }

        form {
            text-align: left;
        }

        #signupSubmit {
            width: 100%;
            border: none;
        }

        .dropdown-menu {
            visibility: hidden;
        }

        .menu-icon {
            visibility: hidden;
        }   

        .hero {
            background-color:rgb(23, 23, 23); 
            color: white;
            padding: 80px 20px;
            text-align: center;
            position: relative;
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 40px;
        }

        .hero img.hero-image {
            width: 100%;
            max-width: 200px;
            height: auto;
            margin: 0 auto 20px;
            display: block;
        }

        .button {
            display: inline-block;
            padding: 15px 30px;
            margin-top: 20px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .button:hover {
            background-color: #ECE057;
            color: black;
        }

        .courseButton {
            display: inline-block;
            padding: 15px 30px;
            margin-top: 20px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .courseButton:hover {
            background-color: #ECE057;
            color: black;
        }

        section {
            padding: 40px 20px;
            text-align: center;
            background-color: white;
        }

        section h3 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        section p {
            font-size: 1.1rem;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 40px;
            background-color: #f9f9f9;
        }

        .feature-box {
            flex-basis: 30%;
            background-color: white;
            padding: 30px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.5);
            text-align: left;
            transition: transform 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-10px);
        }

        .feature-box h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .feature-box p {
            font-size: 1rem;
            line-height: 1.5;
        }

        footer {
            background-color: #085E55;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
            box-shadow: 0px -4px 8px rgba(0, 0, 0, 0.1);
        }

        footer p {
            margin: 0;
        }

        @media (max-width: 875px) {
            .features {
                flex-direction: column;
                align-items: center;
            }

            .feature-box {
                flex-basis: 100%;
                margin-bottom: 20px;
            }

            nav {
                visibility: hidden;
            }

            .dropdown-menu {
                visibility: visible;
                display: none;
                position: absolute;
                z-index: 1;
                top: 50px;
                right: 10px;
                background-color: black;
                border-radius: 5px;
                width: 200px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            }

            .menu-icon {
                visibility: visible;
                font-size: 30px;
                cursor: pointer;
                padding: 10px;
                position: absolute;
                top: 10px;
                right: 10px;
            }

            .menu-icon:hover + .dropdown-menu, .dropdown-menu:hover {
                display: block;
            }

            .dropdown-menu a {
                display: block;
                color: white;
                text-decoration: none;
                padding: 10px;
                border-bottom: 1px solid #444;
            }

            .dropdown-menu a:hover {
                color: yellow;
            }

            .dropdown-menu a:last-child {
                border-bottom: none;
            }
        }
    </style>
";
?>