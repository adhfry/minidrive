import { ref, computed } from 'vue'
import id from '@/lang/id'
import en from '@/lang/en'

const translations = { id, en }
const currentLocale = ref(localStorage.getItem('locale') || 'id')

export function useI18n() {
  const locale = computed({
    get: () => currentLocale.value,
    set: (value) => {
      currentLocale.value = value
      localStorage.setItem('locale', value)
    }
  })

  const t = computed(() => translations[currentLocale.value])

  const setLocale = (newLocale) => {
    locale.value = newLocale
  }

  const toggleLocale = () => {
    locale.value = locale.value === 'id' ? 'en' : 'id'
  }

  return {
    locale,
    t,
    setLocale,
    toggleLocale,
  }
}
