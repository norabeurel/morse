function playAndWait(audio) {
  return new Promise((resolve, reject) => {
    audio.currentTime = 0;        // rembobine si le son a déjà servi
    audio.onended = resolve;      // résout quand le son est fini
    audio.onerror = reject;
    audio.play().catch(reject);   // play() peut échouer (autoplay bloqué)
  });
}

function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

const GAP_BETWEEN_SYMBOLS = 500;  // ms entre points/traits d'une lettre
const GAP_BETWEEN_WORDS   = 1500;

window.addEventListener('DOMContentLoaded',  () => {
  let copyButton = document.querySelector(".response-container .copy-button");
  if(copyButton)
  {
    let reponseText = document.querySelector(".response-container .response-text");
    let copySuccess = document.querySelector(".response-container .copy-success");
    let copyFail = document.querySelector(".response-container .copy-fail");
    copyButton.addEventListener("click", () => {
      navigator.clipboard.writeText(reponseText.textContent).then(
        () => {
          copySuccess.classList.add("show");
          setTimeout(() => {
            copySuccess.classList.remove("show");
          }, 1000);
        },
        () => {
          copyFail.classList.add("show");
          setTimeout(() => {
            copyFail.classList.remove("show");
          }, 1500);
        },
      );
    });
  }

  let audioTi = new Audio('/assets/sounds/ti.mp3');
  let audioTa = new Audio('/assets/sounds/ta.mp3');

  let playButton = document.querySelector('.play');
  playButton.addEventListener('click', async () => {
    for (const word of document.querySelectorAll('.margin-words')) {
      for (const char of word.querySelectorAll(".char")) {

        char.classList.add("show");

        if (char.textContent === '.') {
          await playAndWait(audioTi);
        }
        else if (char.textContent === '-') {
          await playAndWait(audioTa);
        }
        else {
          await sleep(GAP_BETWEEN_SYMBOLS);
        }

        char.classList.remove("show");

      }
      await sleep(GAP_BETWEEN_WORDS);
    }
  });

  let pauseButton = document.querySelector('.pause');
  pauseButton.addEventListener('click', () => {

  });

  /*
  let tiButton = document.querySelector('.ti-btn');
  tiButton.addEventListener('click', () => {
    audioTi.play();
  });

  let taButton = document.querySelector('.ta-btn');
  taButton.addEventListener('click', () => {
    audioTa.play();
  });
 */

/*
  document.querySelectorAll('.margin-words').forEach((word) => {
    let wordContent = word.textContent;
    console.log(wordContent);


    setTimeout(() => {}, 1000);
  });
*/




});
