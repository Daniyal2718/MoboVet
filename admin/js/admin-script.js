/**
 * MoboVet Admin Panel JavaScript
 * Professional admin interface functionality
 */

class MoboVetAdmin {
    constructor() {
        this.currentSection = 'dashboard';
        this.charts = {};
        this.init();
    }

    init() {
        this.initEventListeners();
        this.initCharts();
        this.loadDashboardData();
        this.initSearch();
        this.initMobileMenu();
    }

    initEventListeners() {
        // Navigation links
        const navLinks = document.querySelectorAll('.sidebar .nav-link[data-section]');
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.getAttribute('data-section');
                this.switchSection(section);
            });
        });

        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', this.toggleSidebar.bind(this));
        }

        // Message actions
        this.initMessageActions();

        // Form submissions
        this.initFormHandlers();

        // Real-time updates
        this.startRealTimeUpdates();
    }

    switchSection(sectionName) {
        // Hide all sections
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(section => {
            section.classList.remove('active');
        });

        // Show selected section
        const targetSection = document.getElementById(sectionName);
        if (targetSection) {
            targetSection.classList.add('active');
        }

        // Update navigation
        const navLinks = document.querySelectorAll('.sidebar .nav-link');
        navLinks.forEach(link => {
            link.classList.remove('active');
        });

        const activeLink = document.querySelector(`[data-section="${sectionName}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }

        // Update page title
        const sectionTitle = this.getSectionTitle(sectionName);
        document.getElementById('currentSection').textContent = sectionTitle;
        document.title = `${sectionTitle} - MoboVet Admin`;

        // Load section-specific data
        this.loadSectionData(sectionName);

        this.currentSection = sectionName;
    }

    getSectionTitle(sectionName) {
        const titles = {
            'dashboard': 'Dashboard',
            'messages': 'Messages',
            'pets': 'Pet Management',
            'products': 'Products',
            'appointments': 'Appointments',
            'veterinarians': 'Veterinarians',
            'analytics': 'Analytics',
            'settings': 'Settings'
        };
        return titles[sectionName] || 'Dashboard';
    }

    toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.toggle('active');
        }
    }

    initCharts() {
        // Monthly Statistics Chart
        const statisticsCtx = document.getElementById('statisticsChart');
        if (statisticsCtx) {
            this.charts.statistics = new Chart(statisticsCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Appointments',
                        data: [65, 59, 80, 81, 56, 75],
                        borderColor: '#D2B48C',
                        backgroundColor: 'rgba(210, 180, 140, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#D2B48C',
                        pointBorderColor: '#A0845C',
                        pointHoverBackgroundColor: '#A0845C',
                        pointHoverBorderColor: '#8B7355'
                    }, {
                        label: 'Products Sold',
                        data: [28, 48, 40, 39, 86, 67],
                        borderColor: '#8B7355',
                        backgroundColor: 'rgba(139, 115, 85, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#8B7355',
                        pointBorderColor: '#6F4E37',
                        pointHoverBackgroundColor: '#6F4E37',
                        pointHoverBorderColor: '#5D4037'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    family: 'Poppins',
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#4A4A4A',
                            bodyColor: '#4A4A4A',
                            borderColor: '#D2B48C',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(210, 180, 140, 0.2)'
                            },
                            ticks: {
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(210, 180, 140, 0.2)'
                            },
                            ticks: {
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        }
                    },
                    elements: {
                        point: {
                            radius: 5,
                            hoverRadius: 8
                        }
                    }
                }
            });
        }

        // Pet Categories Chart
        const categoriesCtx = document.getElementById('petCategoriesChart');
        if (categoriesCtx) {
            this.charts.categories = new Chart(categoriesCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Dogs', 'Cats', 'Birds', 'Exotic Pets'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: [
                            '#D2B48C',
                            '#A0845C',
                            '#8B7355',
                            '#6F4E37'
                        ],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverBorderWidth: 4,
                        hoverBorderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: {
                                    family: 'Poppins',
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#4A4A4A',
                            bodyColor: '#4A4A4A',
                            borderColor: '#D2B48C',
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%',
                    elements: {
                        arc: {
                            borderRadius: 5
                        }
                    }
                }
            });
        }
    }

    loadDashboardData() {
        // Simulate loading dashboard statistics
        this.animateCounters();
        this.loadRecentMessages();
        this.updateProgressBars();
    }

    animateCounters() {
        const counters = [
            { element: document.getElementById('msgCount'), target: 12, duration: 1000 },
            { element: document.querySelector('.stat-card:nth-child(2) h4'), target: 28, duration: 1200 },
            { element: document.querySelector('.stat-card:nth-child(3) h4'), target: 15, duration: 1400 },
            { element: document.querySelector('.stat-card:nth-child(4) h4'), target: 42, duration: 1600 }
        ];

        counters.forEach(counter => {
            if (counter.element) {
                this.animateCounter(counter.element, 0, counter.target, counter.duration);
            }
        });
    }

    animateCounter(element, start, end, duration) {
        const startTime = performance.now();
        const animate = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const current = Math.floor(start + (end - start) * this.easeOutQuart(progress));
            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        };
        requestAnimationFrame(animate);
    }

    easeOutQuart(t) {
        return 1 - (--t) * t * t * t;
    }

    updateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach((bar, index) => {
            setTimeout(() => {
                bar.style.width = bar.style.width || ['75%', '65%', '45%', '85%'][index];
            }, 500 + index * 200);
        });
    }

    loadRecentMessages() {
        // This would typically fetch from your PHP backend
        // For now, we'll use the static data already in the HTML
        console.log('Loading recent messages...');
    }

    initMessageActions() {
        // Reply button handlers
        document.addEventListener('click', (e) => {
            if (e.target.closest('.fa-reply')) {
                this.handleMessageReply(e.target);
            } else if (e.target.closest('.fa-trash')) {
                this.handleMessageDelete(e.target);
            }
        });
    }

    handleMessageReply(button) {
        const row = button.closest('tr');
        const email = row.querySelector('td:nth-child(2)').textContent;
        const subject = row.querySelector('td:nth-child(3)').textContent;
        
        // Create a modal or redirect to compose email
        this.showReplyModal(email, subject);
    }

    handleMessageDelete(button) {
        if (confirm('Are you sure you want to delete this message?')) {
            const row = button.closest('tr');
            row.style.transition = 'all 0.3s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateX(-100%)';
            
            setTimeout(() => {
                row.remove();
                this.updateMessageCount();
            }, 300);
        }
    }

    showReplyModal(email, subject) {
        // Create and show a reply modal
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reply to Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="replyForm">
                            <div class="mb-3">
                                <label class="form-label">To:</label>
                                <input type="email" class="form-control" value="${email}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject:</label>
                                <input type="text" class="form-control" value="Re: ${subject}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message:</label>
                                <textarea class="form-control" rows="6" placeholder="Type your reply..."></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary">Send Reply</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
        
        modal.addEventListener('hidden.bs.modal', () => {
            document.body.removeChild(modal);
        });
    }

    updateMessageCount() {
        const currentCount = parseInt(document.getElementById('msgCount').textContent);
        const newCount = Math.max(0, currentCount - 1);
        document.getElementById('msgCount').textContent = newCount;
        
        // Update notification badge
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            badge.textContent = newCount;
            if (newCount === 0) {
                badge.style.display = 'none';
            }
        }
    }

    initFormHandlers() {
        // Handle form submissions
        document.addEventListener('submit', (e) => {
            if (e.target.id === 'replyForm') {
                e.preventDefault();
                this.handleReplySubmission(e.target);
            }
        });
    }

    handleReplySubmission(form) {
        const formData = new FormData(form);
        
        // Show loading state
        const submitBtn = form.closest('.modal').querySelector('.btn-primary');
        const originalText = submitBtn.textContent;
        submitBtn.innerHTML = '<span class="loading"></span> Sending...';
        submitBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            
            // Close modal and show success message
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            modal.hide();
            
            this.showNotification('Reply sent successfully!', 'success');
        }, 2000);
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 150);
        }, 5000);
    }

    initSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.performSearch(e.target.value);
                }, 300);
            });
        }
    }

    performSearch(query) {
        if (query.length < 2) return;
        
        console.log('Searching for:', query);
        // Implement search functionality based on current section
        // This would typically involve API calls to your PHP backend
    }

    loadSectionData(sectionName) {
        switch (sectionName) {
            case 'messages':
                this.loadAllMessages();
                break;
            case 'pets':
                this.loadPetData();
                break;
            case 'products':
                this.loadProductData();
                break;
            case 'appointments':
                this.loadAppointmentData();
                break;
            default:
                console.log(`Loading data for ${sectionName}`);
        }
    }

    loadAllMessages() {
        // Load all messages for the messages section
        console.log('Loading all messages...');
        // This would make an AJAX call to your PHP backend
    }

    loadPetData() {
        // Load pet management data
        console.log('Loading pet data...');
        // This would make an AJAX call to your PHP backend
    }

    loadProductData() {
        // Load product data
        console.log('Loading product data...');
        // This would make an AJAX call to your PHP backend
    }

    loadAppointmentData() {
        // Load appointment data
        console.log('Loading appointment data...');
        // This would make an AJAX call to your PHP backend
    }

    initMobileMenu() {
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            const sidebar = document.querySelector('.sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 768 && 
                sidebar.classList.contains('active') && 
                !sidebar.contains(e.target) && 
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    }

    startRealTimeUpdates() {
        // Simulate real-time updates (in production, use WebSockets or Server-Sent Events)
        setInterval(() => {
            this.updateRealTimeData();
        }, 30000); // Update every 30 seconds
    }

    updateRealTimeData() {
        // Update real-time dashboard data
        if (this.currentSection === 'dashboard') {
            // Simulate new message arrival
            const random = Math.random();
            if (random < 0.1) { // 10% chance of new message
                const currentCount = parseInt(document.getElementById('msgCount').textContent);
                const newCount = currentCount + 1;
                document.getElementById('msgCount').textContent = newCount;
                
                const badge = document.querySelector('.notification-badge');
                if (badge) {
                    badge.textContent = newCount;
                    badge.style.display = 'flex';
                }
                
                this.showNotification('New message received!', 'info');
            }
        }
    }

    // Cleanup method
    destroy() {
        // Clean up charts
        Object.values(this.charts).forEach(chart => {
            if (chart && typeof chart.destroy === 'function') {
                chart.destroy();
            }
        });
        
        // Remove event listeners
        // Implementation depends on how you track listeners
    }
}

// Initialize the admin panel when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.moboVetAdmin = new MoboVetAdmin();
    
    // Additional initialization can go here
    console.log('MoboVet Admin Panel initialized successfully!');
});

// Handle page unload
window.addEventListener('beforeunload', function() {
    if (window.moboVetAdmin) {
        window.moboVetAdmin.destroy();
    }
});