export class Validator {
  static rules = {
    required: (value, fieldName) => {
      if (!value || (typeof value === 'string' && !value.trim())) {
        return `${fieldName} is required`
      }
      return null
    },
    
    minLength: (value, min, fieldName) => {
      if (value && value.length < min) {
        return `${fieldName} must be at least ${min} characters`
      }
      return null
    },
    
    maxLength: (value, max, fieldName) => {
      if (value && value.length > max) {
        return `${fieldName} must not exceed ${max} characters`
      }
      return null
    },
    
    email: (value, fieldName) => {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (value && !emailRegex.test(value)) {
        return `${fieldName} must be a valid email address`
      }
      return null
    },
    
    number: (value, fieldName) => {
      if (value && isNaN(Number(value))) {
        return `${fieldName} must be a number`
      }
      return null
    },
    
    min: (value, min, fieldName) => {
      if (value && Number(value) < min) {
        return `${fieldName} must be at least ${min}`
      }
      return null
    },
    
    max: (value, max, fieldName) => {
      if (value && Number(value) > max) {
        return `${fieldName} must not exceed ${max}`
      }
      return null
    },
    
    futureDate: (value, fieldName) => {
      if (value) {
        const inputDate = new Date(value)
        const today = new Date()
        today.setHours(0, 0, 0, 0)
        
        if (inputDate < today) {
          return `${fieldName} must be a future date`
        }
      }
      return null
    }
  }
  
  static validate(data, schema) {
    const errors = {}
    
    for (const [field, rules] of Object.entries(schema)) {
      const value = data[field]
      const fieldName = this.formatFieldName(field)
      
      for (const rule of rules) {
        let error = null
        
        if (typeof rule === 'string') {
          error = this.rules[rule]?.(value, fieldName)
        } else if (typeof rule === 'object') {
          const { type, ...params } = rule
          error = this.rules[type]?.(value, ...Object.values(params), fieldName)
        } else if (typeof rule === 'function') {
          error = rule(value, fieldName)
        }
        
        if (error) {
          errors[field] = error
          break // Stop at first error for this field
        }
      }
    }
    
    return {
      isValid: Object.keys(errors).length === 0,
      errors
    }
  }
  
  static formatFieldName(field) {
    return field
      .replace(/_/g, ' ')
      .replace(/([A-Z])/g, ' $1')
      .replace(/^./, str => str.toUpperCase())
      .trim()
  }
}

export default Validator