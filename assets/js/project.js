// Student Projects JavaScript - GitHub, Demo, and Video Buttons
document.addEventListener("DOMContentLoaded", function() {
    
    const container = document.getElementById("projectContainer");
    if (!container) {
        console.error("Project container not found!");
        return;
    }

    // Complete Projects Data with Video Links
    const projects = [
        {
            id: 1,
            title: "College Website Modernization",
            shortDesc: "Responsive dynamic website with notices, events and student portal.",
            fullDesc: "This project involves complete modernization of the college website with modern UI/UX design, responsive layouts, and dynamic content management. Features include real-time notices, event calendar, student portal integration, and faculty dashboards. The website is built with modern technologies and follows best practices for performance and accessibility.",
            image: "https://picsum.photos/600/350?random=1",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Rahul Sharma",
                photo: "https://randomuser.me/api/portraits/men/1.jpg",
                bio: "Final year IT student | Full-stack developer | 5⭐ @HackerRank",
                fullBio: "Rahul is a passionate full-stack developer with 3 years of experience in web development. He has worked on 10+ projects and is also a teaching assistant at the college. He specializes in React, Node.js, and modern web technologies."
            },
            features: [
                "Responsive design for all devices",
                "Real-time notice board",
                "Event management system",
                "Student portal with login",
                "Faculty dashboard",
                "Online fee payment",
                "Gallery management"
            ],
            techStack: ["HTML5", "CSS3", "JavaScript", "Bootstrap", "PHP", "MySQL", "AJAX"]
        },
        {
            id: 2,
            title: "Student Management System",
            shortDesc: "Complete system to manage student records, attendance, marks and generate reports.",
            fullDesc: "A comprehensive student management system that automates the entire student lifecycle from admission to alumni. Includes modules for attendance tracking, marks management, report generation, parent communication, and analytics. The system is designed to reduce manual work and improve efficiency.",
            image: "https://picsum.photos/600/350?random=2",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Priya Patel",
                photo: "https://randomuser.me/api/portraits/women/2.jpg",
                bio: "Third year CS student | Database expert | Tech blogger",
                fullBio: "Priya specializes in database design and optimization. She has completed internships at top tech companies and runs a popular tech blog with 10k+ monthly readers. She is passionate about creating efficient and scalable database solutions."
            },
            features: [
                "Student registration",
                "Attendance tracking",
                "Marks management",
                "Report cards generation",
                "Parent portal",
                "SMS/Email notifications",
                "Data analytics"
            ],
            techStack: ["PHP", "MySQL", "Bootstrap", "JavaScript", "AJAX", "Chart.js"]
        },
        {
            id: 3,
            title: "Online Library System",
            shortDesc: "Digital library with search, issue/return, and fine calculation system.",
            fullDesc: "A modern digital library system that allows students to search, issue, and return books online. Includes features like fine calculation, book recommendations, reading history, and digital books section. The system also provides analytics for library usage and popular books.",
            image: "https://picsum.photos/600/350?random=3",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Amit Kumar",
                photo: "https://randomuser.me/api/portraits/men/3.jpg",
                bio: "Second year student | MERN stack developer | Open source contributor",
                fullBio: "Amit is a MERN stack enthusiast who loves building scalable web applications. He has contributed to 5+ open source projects and won several hackathons. He is also the lead of the college coding club."
            },
            features: [
                "Book search with filters",
                "Online issue/return",
                "Fine calculation",
                "Reading history",
                "Book recommendations",
                "Digital books section",
                "Library analytics"
            ],
            techStack: ["MongoDB", "Express.js", "React", "Node.js", "Redux", "Material-UI"]
        },
        {
            id: 4,
            title: "AI Chatbot for College",
            shortDesc: "Intelligent chatbot using NLP to answer student queries about admissions, exams, and campus facilities.",
            fullDesc: "An AI-powered chatbot that uses natural language processing to answer student queries 24/7. Trained on college data including admission procedures, exam schedules, campus facilities, and faculty information. The chatbot learns from interactions and improves over time.",
            image: "https://picsum.photos/600/350?random=4",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Neha Singh",
                photo: "https://randomuser.me/api/portraits/women/4.jpg",
                bio: "AI/ML enthusiast | Python developer | Research paper published",
                fullBio: "Neha is doing research in NLP and has published a paper on 'AI in Education'. She is also the lead of the college AI club and mentors junior students. She has experience with TensorFlow, PyTorch, and various NLP frameworks."
            },
            features: [
                "24/7 query resolution",
                "Natural language processing",
                "Multi-language support",
                "Integration with college database",
                "Voice support",
                "Analytics dashboard",
                "Continuous learning"
            ],
            techStack: ["Python", "TensorFlow", "NLTK", "Flask", "React Native", "MongoDB"]
        },
        {
            id: 5,
            title: "Placement Portal",
            shortDesc: "Online platform for companies to conduct tests, interviews and manage placements.",
            fullDesc: "A comprehensive placement management system that connects students with companies. Features include company registration, student applications, online tests, interview scheduling, placement analytics, and notification system. The portal streamlines the entire placement process.",
            image: "https://picsum.photos/600/350?random=5",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Vikram Verma",
                photo: "https://randomuser.me/api/portraits/men/5.jpg",
                bio: "Final year | Placement coordinator | Java developer",
                fullBio: "Vikram has been the student placement coordinator for 2 years. He has helped 50+ students get placed in top companies and understands the placement process thoroughly. He is also a skilled Java developer."
            },
            features: [
                "Company registration",
                "Student applications",
                "Online tests",
                "Interview scheduling",
                "Placement analytics",
                "Notification system",
                "Resume builder"
            ],
            techStack: ["Java", "Spring Boot", "Angular", "PostgreSQL", "WebSocket", "JWT"]
        },
        {
            id: 6,
            title: "E-Learning Platform",
            shortDesc: "Online courses, video lectures, quizzes and study materials with progress tracking.",
            fullDesc: "A complete e-learning platform with video lectures, interactive quizzes, study materials, and progress tracking. Teachers can upload content and monitor student performance. Students can access courses, take quizzes, and track their learning progress.",
            image: "https://picsum.photos/600/350?random=6",
            github: "https://github.com/",
            demo: "https://example.com",
            videoLink: "https://www.youtube.com/watch?v=dQw4w9WgXcQ", // Video link added
            developer: {
                name: "Anjali Gupta",
                photo: "https://randomuser.me/api/portraits/women/6.jpg",
                bio: "Creative UI/UX designer | Frontend expert | 3 years experience",
                fullBio: "Anjali is a creative designer who focuses on user experience. She has designed 15+ web applications and believes in creating intuitive and accessible designs. She has expertise in React, Figma, and modern UI frameworks."
            },
            features: [
                "Video lectures",
                "Interactive quizzes",
                "Study materials",
                "Progress tracking",
                "Discussion forums",
                "Certificate generation",
                "Teacher dashboard"
            ],
            techStack: ["React", "Node.js", "MongoDB", "Socket.io", "AWS S3", "Redux"]
        }
    ];

    // Container empty karo
    container.innerHTML = "";

    // Projects ke cards banayo - SIRF BASIC INFO
    projects.forEach(function(project, index) {
        const col = document.createElement("div");
        col.className = "col-md-6 col-lg-4";
        
        // Animation delay
        col.style.animation = `fadeIn 0.5s ease-out ${index * 0.1}s both`;

        // CARD MEIN SIRF: Image, Title, Short Description, View Details Button
        col.innerHTML = `
            <div class="card project-card" data-project-id="${project.id}">
                <img src="${project.image}" 
                     class="project-img" 
                     alt="${project.title}"
                     loading="lazy">
                
                <div class="card-body">
                    <h3 class="project-title">${project.title}</h3>
                    <p class="project-description">${project.shortDesc}</p>
                    
                    <!-- View Details Button - CARD KE ANDAR -->
                    <button class="view-details-btn" onclick="showProjectDetails(${project.id})">
                        <i class="bi bi-info-circle"></i> 
                        View Details
                    </button>
                </div>
            </div>
        `;

        container.appendChild(col);
    });

    // Global function for showing details in modal
    window.showProjectDetails = function(projectId) {
        const project = projects.find(p => p.id === projectId);
        if (!project) return;
        
        const modalBody = document.getElementById('modalBody');
        
        // MODAL MEIN FULL DETAILS: GitHub, Demo, Video teeno buttons
        modalBody.innerHTML = `
            <!-- Project Image -->
            <img src="${project.image}" alt="${project.title}" class="detail-image">
            
            <!-- Title -->
            <h2 class="detail-title">${project.title}</h2>
            
            <!-- Full Description -->
            <div class="detail-description">
                <p>${project.fullDesc}</p>
            </div>
            
            <!-- Developer Section -->
            <div class="detail-developer">
                <img src="${project.developer.photo}" alt="${project.developer.name}" class="developer-photo-large">
                <div class="developer-info">
                    <h4>${project.developer.name}</h4>
                    <p>${project.developer.fullBio}</p>
                </div>
            </div>
            
            <!-- THREE ACTION BUTTONS - GitHub, Live Demo, Video -->
            <div class="detail-actions">
                <a href="${project.github}" target="_blank" class="detail-btn github">
                    <i class="bi bi-github"></i> GitHub
                </a>
                <a href="${project.demo}" target="_blank" class="detail-btn demo">
                    <i class="bi bi-eye"></i> Live Demo
                </a>
                <a href="${project.videoLink}" target="_blank" class="detail-btn video">
                    <i class="bi bi-camera-reel"></i> Watch Video
                </a>
            </div>
            
            <!-- Features List -->
            <div class="features-list">
                <h5><i class="bi bi-star me-2"></i>Key Features</h5>
                <ul>
                    ${project.features.map(f => `<li><i class="bi bi-check-circle-fill"></i>${f}</li>`).join('')}
                </ul>
            </div>
            
            <!-- Tech Stack -->
            <div class="tech-stack">
                ${project.techStack.map(tech => `<span class="tech-badge">${tech}</span>`).join('')}
            </div>
        `;
        
        // Modal show karo
        const modal = new bootstrap.Modal(document.getElementById('projectModal'));
        modal.show();
    };

    console.log(`${projects.length} projects loaded successfully!`);
});

// Error handling for images
window.addEventListener('error', function(e) {
    if (e.target.tagName === 'IMG' && !e.target.src.includes('fallback')) {
        e.target.src = 'https://picsum.photos/600/350?random=404';
    }
}, true);