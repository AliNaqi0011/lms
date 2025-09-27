export class ErrorHandler {
  static handleApiError(error) {
    if (error.response) {
      const status = error.response.status
      const data = error.response.data
      
      switch (status) {
        case 400:
          return {
            title: 'Invalid Request',
            message: data.message || 'Please check your input and try again.',
            type: 'warning'
          }
        case 401:
          return {
            title: 'Authentication Required',
            message: 'Please log in to continue.',
            type: 'error'
          }
        case 403:
          return {
            title: 'Access Denied',
            message: 'You do not have permission to perform this action.',
            type: 'error'
          }
        case 422:
          return {
            title: 'Validation Error',
            message: ErrorHandler.formatValidationErrors(data.errors),
            type: 'warning'
          }
        case 500:
          return {
            title: 'Server Error',
            message: 'Something went wrong. Please try again later.',
            type: 'error'
          }
        default:
          return {
            title: 'Error',
            message: data.message || 'An unexpected error occurred.',
            type: 'error'
          }
      }
    } else if (error.request) {
      return {
        title: 'Network Error',
        message: 'Unable to connect. Please check your internet connection.',
        type: 'error'
      }
    } else {
      return {
        title: 'Error',
        message: error.message || 'An unexpected error occurred.',
        type: 'error'
      }
    }
  }

  static formatValidationErrors(errors) {
    if (typeof errors === 'object') {
      const messages = Object.values(errors).flat()
      return messages.join(', ')
    }
    return errors || 'Please check your input.'
  }
}

export default ErrorHandler