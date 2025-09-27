<template>
  <div class="live-classes-container">
    <div class="header-section">
      <h2>My Live Classes</h2>
      <div class="stats-cards">
        <div class="stat-card upcoming">
          <i class="fas fa-clock"></i>
          <div>
            <h3>{{ upcomingCount }}</h3>
            <p>Upcoming</p>
          </div>
        </div>
        <div class="stat-card live">
          <i class="fas fa-video"></i>
          <div>
            <h3>{{ liveCount }}</h3>
            <p>Live Now</p>
          </div>
        </div>
        <div class="stat-card completed">
          <i class="fas fa-check-circle"></i>
          <div>
            <h3>{{ completedCount }}</h3>
            <p>Completed</p>
          </div>
        </div>
      </div>
    </div>

    <div class="classes-list">
      <div v-for="cls in classes" :key="cls.id" class="class-card">
        <div class="class-info">
          <div class="class-header">
            <h3>{{ cls.title }}</h3>
            <span :class="getStatusClass(cls.status)">{{ cls.status }}</span>
          </div>
          <div class="class-details">
            <p><i class="fas fa-book"></i> {{ cls.course.title }}</p>
            <p><i class="fas fa-user-tie"></i> {{ cls.teacher.name }}</p>
            <p><i class="fas fa-calendar"></i> {{ formatDate(cls.scheduled_at) }}</p>
            <p><i class="fas fa-clock"></i> {{ cls.duration }} minutes</p>
          </div>
        </div>
        <div class="class-actions">
          <button v-if="cls.status === 'upcoming'" @click="showDetails(cls)" class="btn-info">
            View Details
          </button>
          <button v-else-if="cls.status === 'live'" @click="joinClass(cls)" class="btn-success">
            Join Now
          </button>
          <span v-else class="text-muted">Class Ended</span>
        </div>
      </div>
    </div>

    <!-- Class Details Modal -->
    <div v-if="showDetailsModal" class="modal-overlay" @click="showDetailsModal = false">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h3>Class Details</h3>
          <button @click="showDetailsModal = false" class="close-btn">&times;</button>
        </div>
        <div class="class-details-content" v-if="selectedClass">
          <div class="detail-item">
            <strong>Title:</strong> {{ selectedClass.title }}
          </div>
          <div class="detail-item">
            <strong>Course:</strong> {{ selectedClass.course.title }}
          </div>
          <div class="detail-item">
            <strong>Teacher:</strong> {{ selectedClass.teacher.name }}
          </div>
          <div class="detail-item">
            <strong>Date & Time:</strong> {{ formatDate(selectedClass.scheduled_at) }}
          </div>
          <div class="detail-item">
            <strong>Duration:</strong> {{ selectedClass.duration }} minutes
          </div>
          <div v-if="selectedClass.description" class="detail-item">
            <strong>Description:</strong><br>{{ selectedClass.description }}
          </div>
        </div>
        <div class="modal-actions">
          <button @click="showDetailsModal = false" class="btn-secondary">Close</button>
          <button @click="joinClass(selectedClass)" class="btn-primary">Join Class</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'StudentLiveClasses',
  data() {
    return {
      classes: [],
      showDetailsModal: false,
      selectedClass: null
    }
  },
  computed: {
    upcomingCount() {
      return this.classes.filter(cls => cls.status === 'upcoming').length
    },
    liveCount() {
      return this.classes.filter(cls => cls.status === 'live').length
    },
    completedCount() {
      return this.classes.filter(cls => cls.status === 'completed').length
    }
  },
  mounted() {
    this.loadClasses()
    setInterval(this.loadClasses, 30000) // Refresh every 30 seconds
  },
  methods: {
    async loadClasses() {
      try {
        const response = await axios.get('/api/student/live-classes')
        this.classes = response.data.map(cls => {
          const now = new Date()
          const classTime = new Date(cls.scheduled_at)
          const endTime = new Date(classTime.getTime() + (cls.duration * 60000))
          
          if (now < classTime) {
            cls.status = 'upcoming'
          } else if (now >= classTime && now <= endTime) {
            cls.status = 'live'
          } else {
            cls.status = 'completed'
          }
          
          return cls
        })
      } catch (error) {
        console.error('Error loading classes:', error)
      }
    },
    showDetails(cls) {
      this.selectedClass = cls
      this.showDetailsModal = true
    },
    joinClass(cls) {
      window.open(cls.join_url, '_blank')
    },
    getStatusClass(status) {
      return {
        'status-upcoming': status === 'upcoming',
        'status-live': status === 'live',
        'status-completed': status === 'completed'
      }
    },
    formatDate(date) {
      return new Date(date).toLocaleString()
    }
  }
}
</script>

<style scoped>
.live-classes-container {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.header-section {
  margin-bottom: 2rem;
}

.header-section h2 {
  margin-bottom: 1.5rem;
  color: #1a365d;
}

.stats-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.stat-card.upcoming { border-left: 4px solid #fbbf24; }
.stat-card.live { border-left: 4px solid #10b981; }
.stat-card.completed { border-left: 4px solid #6b7280; }

.stat-card i {
  font-size: 2rem;
  opacity: 0.7;
}

.stat-card h3 {
  margin: 0;
  font-size: 2rem;
  font-weight: bold;
}

.stat-card p {
  margin: 0;
  color: #64748b;
}

.classes-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.class-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.class-info {
  flex: 1;
}

.class-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.class-header h3 {
  margin: 0;
  color: #1a365d;
}

.status-upcoming { background: #fbbf24; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; }
.status-live { background: #10b981; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; }
.status-completed { background: #6b7280; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; }

.class-details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 0.5rem;
}

.class-details p {
  margin: 0;
  color: #64748b;
}

.class-details i {
  margin-right: 0.5rem;
  width: 16px;
}

.class-actions {
  margin-left: 1rem;
}

.btn-primary, .btn-success, .btn-info, .btn-secondary {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.2s;
}

.btn-primary { background: #1a365d; color: white; }
.btn-success { background: #10b981; color: white; }
.btn-info { background: #0ea5e9; color: white; }
.btn-secondary { background: #6b7280; color: white; }

.text-muted {
  color: #9ca3af;
  font-style: italic;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
}

.class-details-content {
  margin-bottom: 1.5rem;
}

.detail-item {
  margin-bottom: 1rem;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.detail-item:last-child {
  border-bottom: none;
}

.modal-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
}
</style>