import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('../views/public/Home.vue')
  },
  {
    path: '/app',
    redirect: '/dashboard'
  },
  {
    path: '/about',
    name: 'About',
    component: () => import('../views/public/About.vue')
  },
  {
    path: '/courses',
    name: 'PublicCourses',
    component: () => import('../views/public/Courses.vue')
  },
  {
    path: '/enroll-courses/:courseId?',
    name: 'EnrollCourses',
    component: () => import('../views/Courses.vue')
  },
  {
    path: '/donate',
    name: 'Donate',
    component: () => import('../views/public/Donate.vue')
  },
  {
    path: '/contact',
    name: 'Contact',
    component: () => import('../views/public/Contact.vue')
  },
  {
    path: '/blog',
    name: 'Blog',
    component: () => import('../views/public/Home.vue')
  },
  {
    path: '/courses/:id',
    name: 'CourseDetail',
    component: () => import('../views/public/CourseDetail.vue')
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue')
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('../views/Register.vue')
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    redirect: (to) => {
      const authStore = useAuthStore()
      if (authStore.user?.role === 'student') {
        return '/student'
      } else if (authStore.user?.role === 'teacher') {
        return '/teacher'
      }
      return '/login'
    },
    meta: { requiresAuth: true }
  },
  {
    path: '/teacher',
    name: 'TeacherDashboard',
    component: () => import('../views/teacher/Dashboard.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/teacher/courses',
    name: 'TeacherCourses',
    component: () => import('../views/teacher/Courses.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/app/teacher',
    redirect: '/teacher'
  },

  {
    path: '/teacher/grading',
    name: 'TeacherGrading',
    component: () => import('../views/teacher/Grading.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/teacher/live-classes',
    name: 'TeacherLiveClasses',
    component: () => import('../views/teacher/LiveClasses.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/teacher/students',
    name: 'TeacherStudents',
    component: () => import('../views/teacher/Students.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/teacher/earnings',
    name: 'TeacherEarnings',
    component: () => import('../views/teacher/Earnings.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  },
  {
    path: '/student',
    name: 'StudentDashboard',
    component: () => import('../views/student/Dashboard.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/app/student',
    redirect: (to) => {
      // Ensure auth is initialized before redirect
      const authStore = useAuthStore()
      if (window.Laravel && window.Laravel.user && window.Laravel.isAuthenticated) {
        authStore.user = window.Laravel.user
        authStore.isAuthenticated = true
      }
      return '/student'
    }
  },
  {
    path: '/student/courses',
    name: 'StudentCourses',
    component: () => import('../views/student/Courses.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/lectures',
    name: 'StudentLectures',
    component: () => import('../views/student/Lectures.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/live-classes',
    name: 'StudentLiveClasses',
    component: () => import('../views/student/LiveClasses.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/materials',
    name: 'StudentMaterials',
    component: () => import('../views/student/Materials.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/quizzes',
    name: 'StudentQuizzes',
    component: () => import('../views/student/Quizzes.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/exams',
    name: 'StudentExams',
    component: () => import('../views/student/Exams.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/assignments',
    name: 'StudentAssignments',
    component: () => import('../views/student/Assignments.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/payments',
    name: 'StudentPayments',
    component: () => import('../views/student/Payments.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/notifications',
    name: 'StudentNotifications',
    component: () => import('../views/student/Notifications.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/student/profile',
    name: 'StudentProfile',
    component: () => import('../views/Profile.vue'),
    meta: { requiresAuth: true, role: 'student' }
  },
  {
    path: '/teacher/profile',
    name: 'TeacherProfile',
    component: () => import('../views/Profile.vue'),
    meta: { requiresAuth: true, role: 'teacher' }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Not Found route (must be last)
router.addRoute({
  path: '/:pathMatch(.*)*',
  name: 'NotFound',
  component: () => import('../views/public/NotFound.vue')
})

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  // Always try to initialize auth from Laravel window object first
  if (window.Laravel && window.Laravel.user && window.Laravel.isAuthenticated) {
    if (!authStore.user) {
      authStore.user = window.Laravel.user
      authStore.isAuthenticated = true
    }
  }
  
  // Initialize auth if not already done and token exists
  if (!authStore.user && authStore.token) {
    try {
      await authStore.initializeAuth()
    } catch (error) {
      console.error('Auth initialization failed:', error)
      authStore.clearAuth()
    }
  }
  
  // Check authentication requirement
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    window.location.href = '/login'
    return
  }
  
  // Check role requirement
  if (to.meta.role && authStore.user) {
    const userRole = authStore.user.role
    const requiredRole = to.meta.role
    
    if (userRole !== requiredRole) {
      // Redirect to appropriate dashboard based on user role
      switch (userRole) {
        case 'teacher':
          next('/teacher')
          break
        case 'student':
          next('/student')
          break
        case 'super_admin':
        case 'admin':
          window.location.href = '/admin/dashboard'
          break
        default:
          next('/login')
      }
      return
    }
  }
  
  // Redirect authenticated users away from login/register
  if ((to.path === '/login' || to.path === '/register') && authStore.isAuthenticated) {
    const userRole = authStore.user?.role
    switch (userRole) {
      case 'teacher':
        next('/teacher')
        break
      case 'student':
        next('/student')
        break
      case 'super_admin':
      case 'admin':
        window.location.href = '/admin/dashboard'
        break
      default:
        next('/student')
    }
    return
  }
  
  next()
})

export default router