
<?php
$pageTitle = "Heran | Creative Developer & Designer";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include "header.php"; ?>

    <section id="home" class="home">
       <div class="homecontent">
            <p class="intro">HELLO, I'M</p>
            <h1>Heran</h1>
            <h2>
                Creative Developer &
                <span>Designer</span>
            </h2>
            <p class="homedescription">
                I create beautiful digital experiences
                through web development, graphic design,
                and creative storytelling.
            </p>

            <div class="homebuttons">
                <a href="#works" class="btn">Explore My Work</a>
                <a href="#contact" class="btn secondary-btn">
                    Contact Me
                </a>
            </div>
        </div>

        <div class="homeimage">
            <img src="images/profile.jpg"
                 alt="My profile">
        </div>

    </section>

   
    <section id="about" class="about">
      <div class="sectionheading">
            <p>GET TO KNOW ME</p>
            <h2>About Me</h2>
        </div>

        <div class="aboutcontent">

            <div>
                <h3>I'm a Creative Developer</h3>

                <p>
                    I'm passionate about technology, creativity,
                    and building meaningful digital experiences.
                    I enjoy transforming ideas into beautiful
                    and functional products.
                </p>

                <p>
                    My interests include web development,
                    graphic design, artificial intelligence,
                    and video editing.
                </p>
            </div>

            
<div class="skills">
    <h3>My Skills</h3>

    <div class="skillcategory">
        <h4><i class="fa-solid fa-laptop-code"></i> Development</h4>
        <p>HTML & CSS</p>
        <p>JavaScript</p>
        <p>React</p>
        <p>Node.js</p>
        <p>Express.js</p>
        <p>MongoDB</p>
    </div>

    <div class="skillcategory">
        <h4><i class="fa-solid fa-pen-nib"></i> Graphic Design</h4>
        <p>Photoshop</p>
        <p>Illustrator</p>
        <p>InDesign</p>
        <p>Canva</p>
    </div>

    <div class="skillcategory">
        <h4><i class="fa-solid fa-video"></i> Video Editing</h4>
        <p>Premiere Pro</p>
        <p>CapCut</p>
        <p>Visual Storytelling</p>
    </div>
</div>


        </div>

    </section>

  
    <section id="journey" class="journey">
        <div class="sectionheader">
        <h2>My <span>Journey</span></h2>
        <p>A little story about where I started, what I'm building, and where I'm heading.</p>
    </div>

    <div class="timeline">

        <div class="timelineitem">
            <div class="timelinedot"></div>
            <div class="timelinecontent">
                <h3>My Academic Journey</h3>
                <span>Bahir Dar University</span>
                <p>
                    Studying Software Engineering and building
                    a strong foundation in technology and problem-solving.
                </p>
            </div>
        </div>

        <div class="timelineitem">
            <div class="timelinedot"></div>
            <div class="timelinecontent">
                <h3>Discovering Development</h3>
                <span>Learning & Exploring</span>
                <p>
                    Exploring web development and learning how
                    to turn ideas into functional digital experiences.
                </p>
            </div>
        </div>
        <div class="timelineitem">
            <div class="timelinedot"></div>
            <div class="timelinecontent">
                <h3>Building Real Projects</h3>
                <span>Bookwise · ShopHub · Nexora</span>
                <p>
                    Developing real applications, improving my skills,
                    and learning through hands-on experience.
                </p>
            </div>
        </div>

        <div class="timelineitem">
            <div class="timelinedot"></div>
            <div class="timelinecontent">
                <h3>Exploring Creativity</h3>
                <span>Design & Video Editing</span>
                <p>
                    Combining technology with graphic design
                    and video editing to express ideas creatively.
                </p>
            </div>
        </div>

        <div class="timelineitem">
            <div class="timelinedot"></div>
            <div class="timelinecontent">
                <h3>Looking Ahead</h3>
                <span>My Future Vision</span>
                <p>
                    Growing as a full-stack developer, exploring AI,
                    and creating meaningful digital experiences.
                </p>
            </div>
        </div>

    </div>
    </section>

  
    <section id="works" class="works">
         <div class="sectionheading">
            <p>WHAT I'VE CREATED</p>
            <h2>My Works</h2>
        </div>

        <div class="workcontainer">

            <div class="workcard">
                <img src="images/Bookwise.png"
                     alt="Bookwise project">

                <div class="workinfo">
                    <h3>Bookwise</h3>
                    <p>Library Management System</p>
                    <a href="https://library-management-api-heri20.vercel.app">View Project →</a>
                </div>
            </div>

            <div class="workcard">
                <img src="images/Nexora.png"
                     alt="Nexora project">

                <div class="workinfo">
                    <h3>Nexora</h3>
                    <p>Productivity and Goal Management App</p>
                    <a href="#">View Project →</a>
                </div>
            </div>

            <div class="workcard">
                <img src="images/ShopHub.webp"
                     alt="ShopHub project">

                <div class="workinfo">
                    <h3>ShopHub</h3>
                    <p>E-commerce Platform</p>
                    <a href="https://shop-hub-ecommerce-three.vercel.app/">View Project →</a>
                </div>
            </div>

            <div class="workcard">
                <img src="images/creative.webp"
                     alt="Graphic design project">

                <div class="workinfo">
                    <h3>Creative Designs</h3>
                    <p>Graphic Design and Branding</p>
                    <a href="#Creative">View Gallery →</a>
                </div>
            </div>

        </div>
    </section>

    
    <section id="creative" class="gallery">
       <div class="sectionheading">
            <p>MY CREATIVE WORLD</p>
            <h2>Gallery</h2>
        </div>
        <div class="gallerycontainer">
            <img src="images/savory gr.png"
                 alt="Creative design 1">

            <img src="images/novanest.png"
                 alt="Creative design 2">

            <img src="images/webdesigns.png"
                 alt="Creative design 3">
        </div>

    </section>

   
    <section id="contact" class="contact">

        <div class="sectionheading">
            <p>LET'S CONNECT</p>
            <h2>Contact Me</h2>
        </div>

        <form action="contact.php" method="POST">

            <input
                type="text"
                name="name"
                placeholder="Your Name"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Your Email"
                required
            >

            <textarea
                name="message"
                placeholder="Your Message"
                required
            ></textarea>

            <button type="submit" class="btn">
                Send Message
            </button>

        </form>

    </section>

    <?php include  "footer.php"; ?>

    <script src="script.js"></script>

</body>
</html>
