<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{ projects: any[] }>();
</script>

<template>
  <Head title="Jaygeer S. Varona | Portfolio">
    <link rel="stylesheet" href="/portfolio.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap">
  </Head>

  <div>
 
  
  <header class="site-header">
    <div class="nav-wrapper">
 
 
      <nav class="main-nav" aria-label="Main navigation">
        <a href="#home" class="nav-link">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#skills" class="nav-link">Skills</a>
        <a href="#projects" class="nav-link">Projects</a>
        <a href="#experience" class="nav-link">Experience</a>
        <a href="#contact" class="nav-link">Contact</a>
      </nav>
 
      
 
    </div>
  </header>
 
  
  <main>
 
    
    <section id="home" class="hero">
 
      <div class="hero-inner">
 
        <div class="hero-text">
          <h1>Hello, I'm <span class="accent">Jaygeer S. Varona</span></h1>
          <h2>Aspiring Web Developer</h2>
 
          <p class="intro-text">
            Hi! I'm just starting out on my journey to become a web developer.
            I love learning new things and building projects that solve real problems.
          </p>
 
          <div class="hero-buttons">
            <a href="#about" class="btn btn-outline">Learn More</a>
          </div>
        </div>
 
        
        <figure class="hero-photo">
          <div class="circle circle-behind-photo"></div>
          <img src="/Image/pic.jpg" alt="Jaygeer S. Varona profile picture" class="profile-photo">
        </figure>
 
      </div>
    </section>
 
    
    <section id="about" class="about">
      <div class="about-inner">
 
        <h2 class="section-title">About Me</h2>
 
        <p class="about-bio">
          I'm Jaygeer S. Varona, a student at Caraga State University with a growing
          passion for web development. Outside of my studies, I enjoy staying active
          through running, and working with my hands, whether that's writing code
          or fixing up motorcycles.
        </p>
 
        <div class="about-grid">

          
          <div class="about-column-left">
            <article class="about-box">
              <h3>My Goal</h3>
              <p>
                My goal is to graduate on time, find a job, and eventually give back
                to my parents for all the sacrifices and support they have given me.
              </p>
            </article>

            <article class="about-box">
              <h3>Hobbies &amp; Interests</h3>
              <ul>
                <li>Playing online games</li>
                <li>Running</li>
                <li>Fixing and modifying motorcycles</li>
              </ul>
            </article>
          </div>

          
          <div class="about-column-right">
            <article class="about-box about-box-academic">
              <h3>Academic &amp; Personal Background</h3>
              <ul>
                <li>
                  Was a member of the Caraga State University Gaming and Multiplayer
                  Esports Enthusiasts (CSU-GaMEE), competing under the Balanghai Esports
                  Team's Call of Duty Mobile squad, HAAD, during the 2024–2025 academic
                  year.
                </li>
                <li>
                  Part of the Growmate team, which won Champion in the Agriculture and
                  Aqua category at Pagsanyog 2026: Startup Showcase and Pitching
                  Competition, held on May 21, 2026.
                </li>
                <li>
                  Named to the Dean's List for the 2nd Semester of Academic Year
                  2025–2026.
                </li>
              </ul>
            </article>
          </div>

        </div>
 
      </div>
    </section>
 
    
    <section id="skills" class="skills">
      <div class="skills-inner">
 
        <h2 class="section-title">My Skills</h2>
 
        <div class="skills-grid">
 
          
          <article class="skill-card">
            
            <h3>Programming</h3>
            <p>Building and debugging code across different languages and tools.</p>
          </article>
 
          <article class="skill-card">
            
            <h3>Learning Adaptability</h3>
            <p>Quickly picking up new tools, languages, and concepts as needed.</p>
          </article>
 
          <article class="skill-card">
            
            <h3>Problem Solving</h3>
            <p>Breaking down complex issues into clear, workable solutions.</p>
          </article>
 
          <article class="skill-card">
            
            <h3>Creativity</h3>
            <p>Coming up with fresh ideas and creative approaches to challenges.</p>
          </article>
 
          <article class="skill-card">
            
            <h3>Entrepreneurial Thinking</h3>
            <p>Spotting opportunities and turning ideas into real projects.</p>
          </article>
 
          <article class="skill-card">
            
            <h3>Adaptable</h3>
            <p>Staying flexible and adjusting well to new situations and teams.</p>
          </article>
 
        </div>
 
      </div>
    </section>
 
      
    <section id="projects" class="projects">
      <div class="projects-inner">

        <h2 class="section-title">My Projects</h2>
        <p class="projects-subtitle">A showcase of the projects and initiatives I've worked on.</p>

        <div class="projects-grid">
          <article v-for="project in projects" :key="project.id" class="project-card">
            <div v-if="project.image" class="project-image-wrapper">
              <img :src="'/' + project.image" :alt="project.title + ' preview'" class="project-image">
            </div>
            <div class="project-content">
              <h3 class="project-title">{{ project.title }}</h3>
              <p class="project-description">{{ project.description }}</p>
              <div v-if="project.tech" class="project-tech">
                <span v-for="tag in project.tech.split(',')" :key="tag" class="tech-tag">{{ tag.trim() }}</span>
              </div>
              <div v-if="project.project_url" class="project-actions">
                <a :href="project.project_url" class="btn btn-primary" target="_blank" rel="noopener noreferrer">View Project</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="experience" class="education-experience">
      <div class="education-experience-inner">
        <h2 class="section-title">Education &amp; Experience</h2>
        <p class="education-subtitle">My education, achievements, and activities.</p>

        <div class="table-wrapper">
          <table class="education-table">
            <thead>
              <tr>
                <th scope="col">Year</th>
                <th scope="col">Education or Experience</th>
                <th scope="col">Details</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Current</td>
                <td>Caraga State University</td>
                <td>College student developing skills in web development.</td>
              </tr>
              <tr>
                <td>2025–2026</td>
                <td>Dean's List</td>
                <td>Recognized for academic achievement in the 2nd Semester.</td>
              </tr>
              <tr>
                <td>2026</td>
                <td>Growmate - Pagsanyog Startup Showcase</td>
                <td>Part of the team that won Champion in the Agriculture and Aqua category.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="contact" class="contact">
      <div class="contact-inner">
        <h2 class="section-title">Contact</h2>
        <p>
          Thanks for visiting my portfolio. I’m always happy to connect about
          web development, projects, and new opportunities.
        </p>
        <ul class="contact-details">
          <li><a href="mailto:jaygeervarona1@gmail.com">jaygeervarona1@gmail.com</a></li>
        </ul>
        <form class="contact-form" action="mailto:jaygeervarona1@gmail.com" method="post" enctype="text/plain">
          <div class="form-field">
            <label for="contact-name">Name</label>
            <input type="text" id="contact-name" name="Name" autocomplete="name" required>
          </div>

          <div class="form-field">
            <label for="contact-email">Email</label>
            <input type="email" id="contact-email" name="Email" autocomplete="email" required>
          </div>

          <div class="form-field">
            <label for="contact-subject">Subject</label>
            <input type="text" id="contact-subject" name="Subject" required>
          </div>

          <div class="form-field">
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="Message" rows="6" required></textarea>
          </div>

          <button class="contact-submit" type="submit">Send Message</button>
          <p class="form-note">Submitting opens your default email app to send the message.</p>
        </form>
      </div>
    </section>

</main>

<footer class="site-footer">
  <div class="footer-inner">
    <p>&copy; 2026 Jaygeer S. Varona. All rights reserved.</p>
    <a href="#home">Back to top</a>
  </div>
</footer>
  </div>
</template>
