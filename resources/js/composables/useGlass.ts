import { ref } from 'vue'

const KEY = 'esp_glass'
const glass = ref(false)

if (typeof window !== 'undefined') {
    glass.value = localStorage.getItem(KEY) === '1'
    document.documentElement.classList.toggle('glass', glass.value)
}

export function useGlass() {
    function toggle() {
        glass.value = !glass.value
        document.documentElement.classList.toggle('glass', glass.value)
        localStorage.setItem(KEY, glass.value ? '1' : '0')
    }

    return { glass, toggle }
}