function handleCredentialResponse(response) {
  // Decode JWT (Google returns a credential JWT)
  const data = parseJwt(response.credential);

  // Show user info
  document.getElementById("user-info").style.display = "block";
  document.getElementById("user-name").innerText = data.name;
  document.getElementById("user-email").innerText = data.email;
  document.getElementById("user-pic").src = data.picture;
}

// Helper function to decode JWT
function parseJwt(token) {
  const base64Url = token.split('.')[1];
  const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
  const jsonPayload = decodeURIComponent(
    atob(base64)
      .split('')
      .map(c => '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2))
      .join('')
  );
  return JSON.parse(jsonPayload);
}
