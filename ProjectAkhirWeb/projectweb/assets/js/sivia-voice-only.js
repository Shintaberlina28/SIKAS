(function () {
  function loadVoiceList() {
    return new Promise((resolve) => {
      let voices = speechSynthesis.getVoices();

      if (voices.length) {
        resolve(voices);
        return;
      }

      speechSynthesis.onvoiceschanged = () => {
        voices = speechSynthesis.getVoices();
        resolve(voices);
      };

      setTimeout(() => {
        resolve(speechSynthesis.getVoices());
      }, 1000);
    });
  }

  async function getBestVoice() {
    if (!("speechSynthesis" in window)) return null;

    const voices = await loadVoiceList();

    if (!voices.length) return null;

    const scoredVoices = voices.map((voice) => {
      const name = voice.name.toLowerCase();
      const lang = voice.lang.toLowerCase();

      let score = 0;

      if (lang === "id-id") score += 100;
      if (lang.includes("id")) score += 80;

      if (name.includes("indonesia")) score += 50;
      if (name.includes("indonesian")) score += 50;
      if (name.includes("gadis")) score += 45;
      if (name.includes("ardi")) score += 45;

      if (name.includes("natural")) score += 30;
      if (name.includes("neural")) score += 30;
      if (name.includes("google")) score += 20;
      if (name.includes("microsoft")) score += 15;

      if (lang.includes("ms")) score += 10;
      if (lang.includes("en")) score += 5;

      return { voice, score };
    });

    scoredVoices.sort((a, b) => b.score - a.score);

    return scoredVoices[0].voice;
  }

  async function siviaSpeak(text) {
    if (!("speechSynthesis" in window)) {
      console.log("Browser tidak mendukung fitur suara.");
      return;
    }

    speechSynthesis.cancel();

    const voice = await getBestVoice();

    const utterance = new SpeechSynthesisUtterance(text);

    if (voice) {
      utterance.voice = voice;
      utterance.lang = voice.lang || "id-ID";
    } else {
      utterance.lang = "id-ID";
    }

    utterance.rate = 0.92;
    utterance.pitch = 1.05;
    utterance.volume = 1;

    speechSynthesis.speak(utterance);
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener("click", function (e) {
      const menu = e.target.closest("a[data-sivia]");

      if (!menu) return;

      const message = menu.getAttribute("data-sivia");

      if (!message) return;

      sessionStorage.setItem("siviaNextVoice", message);
    });

    const nextVoice = sessionStorage.getItem("siviaNextVoice");

    if (nextVoice) {
      sessionStorage.removeItem("siviaNextVoice");

      setTimeout(function () {
        siviaSpeak(nextVoice);
      }, 500);
    }
  });

  window.siviaSpeak = siviaSpeak;
})();