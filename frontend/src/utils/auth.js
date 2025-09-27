import { useAuthStore } from '../stores/auth'
import router from '../router'

export class AuthGuard {
  static checkAuth() {
    const authStore = useAuthStore()
    if (!authStore.isAuthenticated) {
      router.push('/login')
      return false
    }
    return true
  }

  static checkRole(requiredRole) {
    const authStore = useAuthStore()
    if (!authStore.user || !authStore.user.role) {
      router.push('/login')
      return false
    }
    
    if (authStore.user.role.slug !== requiredRole) {
      router.push('/unauthorized')
      return false
    }
    
    return true
  }

  static checkTeacherAccess() {
    return this.checkRole('teacher')
  }

  static checkStudentAccess() {
    return this.checkRole('student')
  }

  static checkAdminAccess() {
    return this.checkRole('super_admin')
  }
}

export default AuthGuard