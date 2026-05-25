import { ref, onMounted } from 'vue'

const isDark = ref(false)

export function useDarkMode() {

    const applyDark = (value) => {
        isDark.value = value
        if (value) {
            document.documentElement.classList.add('dark')
            localStorage.setItem('theme', 'dark')
        } else {
            document.documentElement.classList.remove('dark')
            localStorage.setItem('theme', 'light')
        }
    }

    const toggle = () => applyDark(!isDark.value)

    onMounted(() => {
        const saved = localStorage.getItem('theme')
        applyDark(saved === 'dark')
    })

    return { isDark, toggle }
}