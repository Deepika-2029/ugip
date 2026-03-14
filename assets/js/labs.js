// labs.js - Laboratory Data and Functionality

// Load lab data
async function loadLabsData() {
  // In a real application, you could fetch from an API
  // For now, return static data
  return [
    // IT Labs
    {
      id: 1,
      name: "Computer Programming Lab",
      incharge: "Mr. Neeraj Verma",
      qualification: "M.Tech (Computer Science)",
      experience: "18+ Years",
      equipment: "40 High-end PCs, Servers, Networking equipment, Software development tools",
      department: "it",
      image: "https://images.unsplash.com/photo-1573164713988-8665fc963095?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Computer Programming Lab is equipped with modern computers and software to support programming courses in C, C++, Java, Python, and web technologies. Students work on projects and assignments in a collaborative environment.",
      contact: "IT Block, Room 101 | Phone: +91-9876543230",
      priority: 1
    },
    {
      id: 2,
      name: "Networking Lab",
      incharge: "Mr. Rajesh Kumar Lohani",
      qualification: "M.Tech (IT)",
      experience: "12+ Years",
      equipment: "Cisco routers, switches, firewalls, network simulators, server racks",
      department: "it",
      image: "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Networking Lab provides hands-on experience with enterprise networking equipment. Students learn to configure, troubleshoot, and secure networks using industry-standard devices.",
      contact: "IT Block, Room 102 | Phone: +91-9876543231",
      priority: 2
    },

    // Electronics Labs
    {
      id: 3,
      name: "Electronics Lab",
      incharge: "Mrs. Jayanti Khati",
      qualification: "Ph.D. (Electronics)",
      experience: "20+ Years",
      equipment: "Oscilloscopes, function generators, power supplies, spectrum analyzers, soldering stations",
      department: "electronics",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Electronics Lab is equipped for experiments in analog and digital electronics, microcontrollers, and communication systems. Students build and test circuits using modern test equipment.",
      contact: "Electronics Block, Room 201 | Phone: +91-9876543232",
      priority: 3
    },

    // Electrical Labs
    {
      id: 4,
      name: "Electrical Machines Lab",
      incharge: "Mrs. Ranjana Rawat",
      qualification: "Ph.D. (Electrical Engineering)",
      experience: "22+ Years",
      equipment: "DC motors, AC motors, generators, transformers, power analyzers, load banks",
      department: "electrical",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Electrical Machines Lab allows students to study the characteristics and performance of various electrical machines through practical experiments and load tests.",
      contact: "Electrical Block, Room 301 | Phone: +91-9876543233",
      priority: 4
    },
    {
      id: 5,
      name: "Power Systems Lab",
      incharge: "Mr. Amit Joshi",
      qualification: "M.Tech (Power Systems)",
      experience: "15+ Years",
      equipment: "Transmission line simulator, protection relays, power quality analyzers, SCADA software",
      department: "electrical",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Power Systems Lab focuses on simulation and analysis of electrical power networks. Students learn about load flow, fault analysis, and protection schemes.",
      contact: "Electrical Block, Room 302 | Phone: +91-9876543234",
      priority: 5
    },

    // Civil Labs
    {
      id: 6,
      name: "Concrete Technology Lab",
      incharge: "Ms. Kavita Negi",
      qualification: "Ph.D. (Structural Engineering)",
      experience: "18+ Years",
      equipment: "Compression testing machine, slump cone, curing tanks, mixers, sieve shakers",
      department: "civil",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Concrete Technology Lab is used for testing properties of concrete ingredients and hardened concrete. Students perform mix design, workability, and strength tests.",
      contact: "Civil Block, Room 401 | Phone: +91-9876543235",
      priority: 6
    },
    {
      id: 7,
      name: "Geotechnical Engineering Lab",
      incharge: "Prof. Sunita Sharma",
      qualification: "M.Tech (Geotechnical)",
      experience: "15+ Years",
      equipment: "Triaxial test apparatus, direct shear apparatus, consolidometer, permeability apparatus",
      department: "civil",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Geotechnical Lab provides facilities for testing soil properties, including strength, consolidation, and permeability. Students learn site investigation techniques.",
      contact: "Civil Block, Room 402 | Phone: +91-9876543236",
      priority: 7
    },

    // Mechanical Labs
    {
      id: 8,
      name: "Thermal Engineering Lab",
      incharge: "Mrs. Ruchita Joshi",
      qualification: "Ph.D. (Mechanical)",
      experience: "20+ Years",
      equipment: "IC engine test rigs, heat exchanger setup, refrigeration trainer, steam turbine",
      department: "mechanical",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Thermal Lab enables students to study thermodynamics and heat transfer through experiments on engines, heat exchangers, and refrigeration cycles.",
      contact: "Mechanical Block, Room 501 | Phone: +91-9876543237",
      priority: 8
    },
    {
      id: 9,
      name: "Manufacturing Lab",
      incharge: "Prof. Anil Rawat",
      qualification: "M.Tech (Production)",
      experience: "12+ Years",
      equipment: "Lathe machines, milling machines, drilling machines, CNC trainer, welding setups",
      department: "mechanical",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Manufacturing Lab provides hands-on experience with conventional and CNC machines. Students learn machining, welding, and fabrication processes.",
      contact: "Mechanical Block, Room 502 | Phone: +91-9876543238",
      priority: 9
    },

    // Pharmacy Labs
    {
      id: 10,
      name: "Pharmaceutics Lab",
      incharge: "Mrs. Pratibha Arya",
      qualification: "Ph.D. (Pharmaceutical Sciences)",
      experience: "18+ Years",
      equipment: "Tablet press, dissolution tester, stability chamber, mixing equipment, UV spectrophotometer",
      department: "pharmacy",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Pharmaceutics Lab is used for formulation and evaluation of dosage forms like tablets, capsules, and liquids. Students learn drug formulation techniques.",
      contact: "Pharmacy Block, Room 601 | Phone: +91-9876543239",
      priority: 10
    },
    {
      id: 11,
      name: "Pharmacology Lab",
      incharge: "Mrs. Ajali Agarwal",
      qualification: "M.Pharm (Pharmacology)",
      experience: "10+ Years",
      equipment: "Animal models, organ baths, data acquisition systems, microscopes",
      department: "pharmacy",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Pharmacology Lab provides facilities for studying drug actions on biological systems using simulated and experimental models.",
      contact: "Pharmacy Block, Room 602 | Phone: +91-9876543240",
      priority: 11
    },

    // Basic Science Labs
    {
      id: 12,
      name: "Physics Lab",
      incharge: "Dr. Meera Joshi",
      qualification: "Ph.D. (Physics)",
      experience: "15+ Years",
      equipment: "Optical benches, lasers, spectrometers, oscilloscopes, electronics kits",
      department: "basic-science",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Physics Lab supports experiments in optics, mechanics, electricity, and modern physics. Students gain practical understanding of physical principles.",
      contact: "Main Building, Room 701 | Phone: +91-9876543241",
      priority: 12
    },
    {
      id: 13,
      name: "Chemistry Lab",
      incharge: "Mr. Alok Pandey",
      qualification: "M.Tech (Chemistry)",
      experience: "10+ Years",
      equipment: "Analytical balances, pH meters, spectrophotometers, distillation units, fume hoods",
      department: "basic-science",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Chemistry Lab is equipped for qualitative and quantitative analysis, synthesis, and titration experiments. Students learn laboratory safety and analytical techniques.",
      contact: "Main Building, Room 702 | Phone: +91-9876543242",
      priority: 13
    },

    // Workshop
    {
      id: 14,
      name: "Workshop",
      incharge: "Mr. H.N. Upreti",
      qualification: "Diploma (Mechanical)",
      experience: "25+ Years",
      equipment: "Carpentry tools, fitting tools, welding machines, smithy furnaces, sheet metal equipment",
      department: "workshop",
      image: "https://images.unsplash.com/photo-1581092335871-4c3c3b6b1c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
      about: "The Workshop provides hands-on training in carpentry, fitting, welding, smithy, and sheet metal work. Students learn basic manufacturing skills.",
      contact: "Workshop Building | Phone: +91-9876543243",
      priority: 14
    }
  ];
}

// DOM Elements
const labContainer = document.getElementById('labContainer');
const labDetailModal = document.getElementById('labDetailModal');
const labDetailClose = document.getElementById('labDetailClose');

let allLabs = [];

document.addEventListener('DOMContentLoaded', async function() {
  console.log('Labs JS loaded');

  allLabs = await loadLabsData();
  renderLabList('all');
  setupLabEventListeners();

  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 1000, once: true, offset: 100 });
  }
});

function setupLabEventListeners() {
  const filterButtons = document.querySelectorAll('.filter-btn');
  if (filterButtons.length > 0) {
    filterButtons.forEach(button => {
      button.addEventListener('click', function() {
        filterButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        const filterValue = this.getAttribute('data-filter');
        renderLabList(filterValue);
      });
    });
  }

  if (labDetailClose) {
    labDetailClose.addEventListener('click', closeLabModal);
  }

  if (labDetailModal) {
    labDetailModal.addEventListener('click', function(e) {
      if (e.target === labDetailModal) {
        closeLabModal();
      }
    });
  }

  const labDetailContent = document.querySelector('.lab-detail-content');
  if (labDetailContent) {
    labDetailContent.addEventListener('click', e => e.stopPropagation());
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && labDetailModal && labDetailModal.classList.contains('show')) {
      closeLabModal();
    }
  });
}

function renderLabList(filter = 'all') {
  if (!labContainer) return;

  let labsToShow = [];
  if (filter === 'all') {
    labsToShow = [...allLabs].sort((a, b) => (a.priority || 99) - (b.priority || 99));
  } else {
    labsToShow = allLabs.filter(lab => lab.department === filter);
  }

  renderLabCards(labsToShow, labContainer);
}

function renderLabCards(labsArray, container) {
  if (!container) return;
  container.innerHTML = '';

  if (labsArray.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <i class="bi bi-flask display-1 text-muted"></i>
        <h4 class="mt-3">No labs found</h4>
        <p class="text-muted">Please check back later for updates</p>
      </div>`;
    return;
  }

  labsArray.forEach(lab => {
    const card = document.createElement('div');
    card.className = 'col-md-6 col-lg-4 mb-4';
    card.innerHTML = `
      <div class="lab-card" data-lab-id="${lab.id}">
        <span class="department-badge">${lab.department}</span>
        <div class="lab-img-container">
          <img src="${lab.image}" alt="${lab.name}" class="lab-thumbnail">
          <div class="lab-overlay">
            <h3 class="lab-name">${lab.name}</h3>
            <p class="lab-incharge">In-charge: ${lab.incharge}</p>
          </div>
        </div>
        <div class="lab-card-body">
          <p class="lab-qualification">${lab.qualification}</p>
          <span class="lab-experience">Exp: ${lab.experience}</span>
          <p class="lab-equipment mt-2">${lab.equipment}</p>
          <button class="btn view-details-btn w-100">View Details</button>
        </div>
      </div>
    `;

    const cardElement = card.querySelector('.lab-card');
    cardElement.addEventListener('click', () => showLabDetail(lab));

    const viewBtn = card.querySelector('.view-details-btn');
    viewBtn.addEventListener('click', e => {
      e.stopPropagation();
      showLabDetail(lab);
    });

    container.appendChild(card);
  });
}

function showLabDetail(lab) {
  if (!labDetailModal) return;

  document.getElementById('labDetailMainImage').src = lab.image;
  document.getElementById('labDetailName').textContent = lab.name;
  document.getElementById('labDetailIncharge').textContent = `Lab In-charge: ${lab.incharge}`;
  document.getElementById('labDetailAbout').textContent = lab.about || '';
  document.getElementById('labDetailInchargeName').textContent = lab.incharge || '';
  document.getElementById('labDetailQualification').textContent = lab.qualification || '';
  document.getElementById('labDetailEquipment').textContent = lab.equipment || '';
  document.getElementById('labDetailContact').textContent = lab.contact || '';

  labDetailModal.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeLabModal() {
  labDetailModal.classList.remove('show');
  document.body.style.overflow = 'auto';
}