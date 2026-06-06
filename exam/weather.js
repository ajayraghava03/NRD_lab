async function getWeather() {
  const city = document.getElementById("city").value;
  const apiKey = "44957cd84386dad9e15551a6d56bb0bb"; // 🔁 Replace with your actual key
  const url = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`;

  
    const response = await fetch(url);


    const data = await response.json();

    const output = `
      Weather in ${data.name}, ${data.sys.country}:<br>
      🌡 Temperature: ${data.main.temp}°C<br>
      🌥 Condition: ${data.weather[0].description}<br>
      💨 Wind Speed: ${data.wind.speed} m/s
    `;

    document.getElementById("weather-output").innerHTML = output;
  
}