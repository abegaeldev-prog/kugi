
$(document).ready(function(){

console.log("hello songs!");
const lyricsInput = document.getElementById('lyrics-input');
const songOutput = document.getElementById('song-output');
const songForm = document.getElementById('lyrics-input');
const rawLyricsInput = document.getElementById('raw-lyrics');

// Function to format and display the song lyrics with chords
function formatSong() {
  const inputText = lyricsInput.value;
  const chordRegex = /\[([A-Za-z#b0-9]+)\]/g;

  // Replace chords with a span element to style them
  const formattedText = inputText.replace(chordRegex, (match, chord) => {
    return `<span class="chord">${chord}</span>`; // Style the chord
  });

  // Display the formatted lyrics with chords
  songOutput.innerHTML = formattedText || 'Enter some lyrics and chords above.';
  songForm.innerHTML = formattedText;
  // Store the raw lyrics content (no formatting)
  rawLyricsInput.value = inputText;
}

// Event listener to update the output every time the input changes
lyricsInput.addEventListener('input', formatSong);

});

