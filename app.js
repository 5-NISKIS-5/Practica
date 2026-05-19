let slides = document.querySelectorAll('.slide').length
let slide = document.querySelectorAll('.slide')
let buttonNext = document.querySelector('.next')
let buttonPrev = document.querySelector('.prev')

let currentIndex = 0

function showSlide(index) {
  slide[currentIndex].classList.remove('active')
  currentIndex = index
  slide[currentIndex].classList.add('active')
}

buttonNext.addEventListener('click', function () {
  let index = currentIndex + 1
  if (index >= slides) {
    index = 0
  }

  showSlide(index)
})

buttonPrev.addEventListener('click', function () {
  let index = currentIndex - 1
  if (index < 0) {
    index = slides - 1
  }

  showSlide(index)
})