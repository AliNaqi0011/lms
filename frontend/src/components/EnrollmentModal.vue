<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
      <!-- Header -->
      <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white p-6 rounded-t-2xl">
        <div class="flex justify-between items-center">
          <div>
            <h2 class="text-2xl font-bold">Enroll in Course</h2>
            <p class="text-emerald-100 mt-1">Complete your enrollment in 3 easy steps</p>
          </div>
          <button @click="$emit('close')" class="text-white hover:text-gray-200 transition-colors">
            <i class="fas fa-times text-2xl"></i>
          </button>
        </div>
        
        <!-- Progress Steps -->
        <div class="flex items-center mt-6 space-x-4">
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold', 
                         currentStep >= 1 ? 'bg-white text-emerald-600' : 'bg-emerald-500 text-white']">
              1
            </div>
            <span class="ml-2 text-sm">Student Info</span>
          </div>
          <div class="flex-1 h-1 bg-emerald-500 rounded"></div>
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold', 
                         currentStep >= 2 ? 'bg-white text-emerald-600' : 'bg-emerald-500 text-white']">
              2
            </div>
            <span class="ml-2 text-sm">Payment</span>
          </div>
          <div class="flex-1 h-1 bg-emerald-500 rounded"></div>
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold', 
                         currentStep >= 3 ? 'bg-white text-emerald-600' : 'bg-emerald-500 text-white']">
              3
            </div>
            <span class="ml-2 text-sm">Confirmation</span>
          </div>
        </div>
      </div>

      <!-- Course Info Card -->
      <div class="p-6 bg-gray-50 border-b">
        <div class="flex items-center space-x-4">
          <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center">
            <i class="fas fa-graduation-cap text-white text-2xl"></i>
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-gray-900 text-lg">{{ course.title }}</h3>
            <p class="text-gray-600 text-sm mt-1">{{ course.description.substring(0, 100) }}...</p>
            <div class="flex items-center justify-between mt-2">
              <span class="text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>{{ course.duration_hours }} hours
              </span>
              <span class="text-2xl font-bold text-emerald-600">${{ course.price }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 1: Student Information -->
      <div v-if="currentStep === 1" class="p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">
          <i class="fas fa-user-circle text-emerald-600 mr-2"></i>Student Information
        </h3>
        
        <form @submit.prevent="proceedToPayment" class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-user mr-1 text-emerald-600"></i>Full Name *
              </label>
              <input
                v-model="studentData.name"
                type="text"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                placeholder="Enter your full name"
              />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope mr-1 text-emerald-600"></i>Email Address *
              </label>
              <input
                v-model="studentData.email"
                type="email"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                placeholder="Enter your email"
              />
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              <i class="fas fa-phone mr-1 text-emerald-600"></i>Phone Number
            </label>
            <input
              v-model="studentData.phone"
              type="tel"
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
              placeholder="Enter your phone number"
            />
          </div>

          <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start">
              <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
              <div>
                <h4 class="font-semibold text-blue-900">Account Creation</h4>
                <p class="text-blue-700 text-sm mt-1">
                  We'll create your student account automatically. You'll receive login credentials via email after enrollment.
                </p>
              </div>
            </div>
          </div>
          
          <div class="flex justify-end space-x-4 pt-4">
            <button
              type="button"
              @click="$emit('close')"
              class="px-6 py-3 text-gray-600 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl hover:from-emerald-700 hover:to-teal-700 transition-all transform hover:scale-105 shadow-lg"
            >
              Continue to Payment
              <i class="fas fa-arrow-right ml-2"></i>
            </button>
          </div>
        </form>
      </div>

      <!-- Step 2: Payment -->
      <div v-if="currentStep === 2" class="p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">
          <i class="fas fa-credit-card text-emerald-600 mr-2"></i>Payment Information
        </h3>
        
        <!-- Payment Summary -->
        <div class="bg-gray-50 rounded-xl p-4 mb-6">
          <div class="flex justify-between items-center">
            <span class="text-gray-700">Course Fee</span>
            <span class="font-semibold">${{ course.price }}</span>
          </div>
          <div class="flex justify-between items-center mt-2">
            <span class="text-gray-700">Processing Fee</span>
            <span class="font-semibold">$0.00</span>
          </div>
          <hr class="my-3">
          <div class="flex justify-between items-center text-lg font-bold">
            <span>Total Amount</span>
            <span class="text-emerald-600">${{ course.price }}</span>
          </div>
        </div>

        <!-- Stripe Card Element -->
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Card Information</label>
            <div id="card-element" class="p-4 border border-gray-300 rounded-xl bg-white"></div>
            <div id="card-errors" class="text-red-600 text-sm mt-2"></div>
          </div>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mt-6">
          <div class="flex items-start">
            <i class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i>
            <div>
              <h4 class="font-semibold text-green-900">Secure Payment</h4>
              <p class="text-green-700 text-sm mt-1">
                Your payment information is encrypted and secure. We use industry-standard security measures.
              </p>
            </div>
          </div>
        </div>
        
        <div class="flex justify-end space-x-4 pt-6">
          <button
            @click="currentStep = 1"
            class="px-6 py-3 text-gray-600 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors"
          >
            <i class="fas fa-arrow-left mr-2"></i>Back
          </button>
          <button
            @click="processPayment"
            :disabled="processing"
            class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all transform hover:scale-105 shadow-lg disabled:opacity-50"
          >
            <span v-if="processing">
              <i class="fas fa-spinner fa-spin mr-2"></i>Processing...
            </span>
            <span v-else>
              <i class="fas fa-lock mr-2"></i>Pay ${{ course.price }}
            </span>
          </button>
        </div>
      </div>

      <!-- Step 3: Success -->
      <div v-if="currentStep === 3" class="p-6 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
          <i class="fas fa-check text-green-600 text-3xl"></i>
        </div>
        
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Enrollment Successful! 🎉</h3>
        <p class="text-gray-600 mb-6">
          Welcome to <strong>{{ course.title }}</strong>! Your enrollment has been completed successfully.
        </p>
        
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-left">
          <h4 class="font-semibold text-blue-900 mb-2">What happens next?</h4>
          <ul class="text-blue-700 text-sm space-y-1">
            <li><i class="fas fa-check mr-2"></i>Admin will verify your payment</li>
            <li><i class="fas fa-check mr-2"></i>A qualified teacher will be assigned to you</li>
            <li><i class="fas fa-check mr-2"></i>You'll receive login credentials via email</li>
            <li><i class="fas fa-check mr-2"></i>Course materials will be available in your dashboard</li>
          </ul>
        </div>
        
        <button
          @click="$emit('enrolled')"
          class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl hover:from-emerald-700 hover:to-teal-700 transition-all transform hover:scale-105 shadow-lg"
        >
          <i class="fas fa-home mr-2"></i>Continue
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue'

const props = defineProps(['course'])
const emit = defineEmits(['close', 'enrolled'])

const currentStep = ref(1)
const processing = ref(false)
const stripe = ref(null)
const elements = ref(null)
const cardElement = ref(null)

const studentData = ref({
  name: '',
  email: '',
  phone: ''
})

const proceedToPayment = async () => {
  currentStep.value = 2
  await nextTick()
  initializeStripe()
}

const initializeStripe = async () => {
  // Load Stripe
  if (!window.Stripe) {
    const script = document.createElement('script')
    script.src = 'https://js.stripe.com/v3/'
    document.head.appendChild(script)
    
    await new Promise(resolve => {
      script.onload = resolve
    })
  }
  
  stripe.value = window.Stripe('pk_test_51RrFXmRK2o7GP92xFvTGx1cxGoTGutwORp0BRGMUF1rdRsPSlCmQHQnUB9XpB7FCuGovvPoz3sviFK17RizoLWzi009bNrr4EX')
  elements.value = stripe.value.elements()
  
  cardElement.value = elements.value.create('card', {
    style: {
      base: {
        fontSize: '16px',
        color: '#424770',
        '::placeholder': {
          color: '#aab7c4',
        },
      },
    },
  })
  
  cardElement.value.mount('#card-element')
  
  cardElement.value.on('change', ({error}) => {
    const displayError = document.getElementById('card-errors')
    if (error) {
      displayError.textContent = error.message
    } else {
      displayError.textContent = ''
    }
  })
}

const processPayment = async () => {
  if (!stripe.value || !cardElement.value) {
    alert('Payment system not ready. Please try again.')
    return
  }
  
  processing.value = true
  
  try {
    // Create payment intent
    const intentResponse = await fetch('http://localhost:8000/api/create-payment-intent', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        amount: props.course.price,
        course_id: props.course.id
      }),
    })
    
    const intentData = await intentResponse.json()
    
    if (!intentData.success) {
      throw new Error(intentData.message)
    }
    
    // Confirm payment with Stripe
    const { error, paymentIntent } = await stripe.value.confirmCardPayment(
      intentData.client_secret,
      {
        payment_method: {
          card: cardElement.value,
          billing_details: {
            name: studentData.value.name,
            email: studentData.value.email,
          },
        }
      }
    )
    
    if (error) {
      throw new Error(error.message)
    }
    
    if (paymentIntent.status === 'succeeded') {
      // Enroll student with confirmed payment
      const response = await fetch('http://localhost:8000/api/enroll-student', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          course_id: props.course.id,
          student_name: studentData.value.name,
          student_email: studentData.value.email,
          student_phone: studentData.value.phone,
          payment_method: 'stripe',
          stripe_payment_intent_id: paymentIntent.id,
        }),
      })
      
      const data = await response.json()
      
      if (data.success) {
        currentStep.value = 3
      } else {
        alert('Enrollment failed: ' + data.message)
      }
    }
  } catch (error) {
    console.error('Payment error:', error)
    alert('Payment failed: ' + error.message)
  } finally {
    processing.value = false
  }
}
</script>