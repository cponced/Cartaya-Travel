
  async function fetchSuggestions() {
    const input = document.getElementById('location-input').value;
    if (input.length < 3) {  // Espera hasta que el usuario escriba al menos 3 caracteres
        document.getElementById('suggestions-list').innerHTML = '';
        return;
    }

    const response = await fetch(`https://booking-com.p.rapidapi.com/v1/hotels/locations?name=${input}&locale=es`, {
        method: 'GET',
        headers: {
            'X-RapidAPI-Host': 'booking-com.p.rapidapi.com',
            'X-RapidAPI-Key': 'd4577aa2a4msh62f724a52719556p1b8350jsnf235191597dc'
        }
    });
    
    const data = await response.json();
    displaySuggestions(data);
}

function displaySuggestions(suggestions) {
    const suggestionsList = document.getElementById('suggestions-list');
    suggestionsList.innerHTML = '';
    
    suggestions.forEach(suggestion => {
        const item = document.createElement('div');
        item.classList.add('suggestion-item');
        item.textContent = `${suggestion.name}, ${suggestion.country}`;
        item.onclick = () => selectSuggestion(suggestion.name);
        suggestionsList.appendChild(item);
    });
}

function selectSuggestion(name) {
    document.getElementById('location-input').value = name;
    document.getElementById('suggestions-list').innerHTML = '';
}

