# Flyingdarkdev - Glassmorphic Monorepo Template

A stunning, modern monorepo template featuring a beautiful glassmorphic design with smooth gradients and elegant contrast. This template combines a Next.js frontend with a PHP backend, creating a powerful full-stack solution with an eye-catching UI.

## ✨ Features

### 🎨 **Glassmorphic Design**
- Beautiful glassmorphic UI with backdrop blur effects
- Smooth gradients (purple, blue, pink color scheme)
- Dotted dark background pattern
- Elegant contrast and modern aesthetics
- Responsive design for all devices

### 🚀 **Frontend (Next.js)**
- Next.js 14 with React 18
- TailwindCSS for styling
- Framer Motion for smooth animations
- Lucide React icons
- Glassmorphic components and utilities
- Real-time backend connection status

### ⚡ **Backend (PHP)**
- Clean PHP API structure
- RESTful endpoints
- Beautiful admin dashboard
- Real-time monitoring
- API documentation
- Performance metrics

### 🛠️ **Development Tools**
- Docker support for easy deployment
- Hot reload in development
- Optimized build process
- Modern tooling and best practices

## 📁 Project Structure

```
├── frontend/                 # Next.js Frontend
│   ├── pages/               # Next.js pages
│   ├── styles/              # Global styles and utilities
│   ├── components/          # Reusable components
│   └── package.json         # Frontend dependencies
├── backend/                  # PHP Backend
│   ├── api/                 # API endpoints
│   ├── dashboard.php        # Admin dashboard
│   ├── index.php            # Main API router
│   └── Dockerfile           # Backend Docker config
├── docker-compose.yml        # Docker configuration
└── README.md                # This file
```

## 🚀 Quick Start

### Using Docker (Recommended)

1. Clone the repository
2. Run with Docker Compose:
   ```bash
   docker-compose up -d
   ```
3. Open your browser:
   - Frontend: http://localhost:3000
   - Backend Dashboard: http://localhost:8080/dashboard.php
   - Backend API: http://localhost:8080/

### Manual Setup

#### Frontend Setup
```bash
cd frontend
npm install
npm run dev
```

#### Backend Setup
```bash
cd backend
# Start PHP development server
php -S localhost:8080
```

## 🎯 Available Endpoints

### Backend API
- `GET /` - Status and server information
- `GET /api/users` - List users
- `POST /api/users` - Create user
- `GET /api/test` - Test endpoint

### Frontend Pages
- `/` - Landing page with glassmorphic design
- `/api/php` - Backend API proxy

## 🎨 Design System

### Color Palette
- **Primary**: Purple (#a855f7), Blue (#3b82f6), Pink (#ec4899)
- **Background**: Dark with dotted pattern
- **Glass**: Semi-transparent with backdrop blur

### Components
- Glass cards with hover effects
- Gradient text and buttons
- Smooth animations and transitions
- Interactive elements with glow effects

## 📊 Features Showcase

### Frontend Features
- ✅ Glassmorphic navigation bar
- ✅ Hero section with animated gradients
- ✅ Real-time API status display
- ✅ Feature cards with hover effects
- ✅ Statistics dashboard
- ✅ Responsive design
- ✅ Smooth scroll animations

### Backend Features
- ✅ Beautiful admin dashboard
- ✅ Real-time monitoring
- ✅ API endpoint status
- ✅ Performance metrics
- ✅ Activity logs
- ✅ Glassmorphic UI matching frontend

## 🛠️ Technologies Used

### Frontend
- **Next.js 14** - React framework
- **React 18** - UI library
- **TailwindCSS** - Utility-first CSS
- **Framer Motion** - Animation library
- **Lucide React** - Icon library

### Backend
- **PHP 8+** - Backend language
- **Docker** - Containerization
- **REST API** - API architecture

## 🎯 Customization

### Adding Your Brand
1. Update the Flyingdarkdev branding in both frontend and backend
2. Modify the color scheme in `tailwind.config.js`
3. Customize the glassmorphic effects in CSS utilities
4. Add your own logo and assets

### Extending the Template
- Add new API endpoints in `backend/index.php`
- Create new pages in `frontend/pages/`
- Build reusable components in `frontend/components/`
- Customize the dashboard in `backend/dashboard.php`

## 📱 Responsive Design

The template is fully responsive and works seamlessly on:
- 🖥️ Desktop computers
- 💻 Laptops and tablets
- 📱 Mobile devices

## 🚀 Deployment

### Docker Deployment
```bash
docker-compose up -d --build
```

### Production Deployment
1. Build the frontend: `npm run build`
2. Configure your web server (Apache/Nginx)
3. Set up PHP environment
4. Configure database if needed

## 🤝 Contributing

Feel free to submit issues and enhancement requests!

## 📄 License

This template is open source and available under the MIT License.

---

**Built with ❤️ by Flyingdarkdev**
*Featuring beautiful glassmorphic design with smooth gradients and elegant contrast*
