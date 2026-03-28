const { GoogleAuth } = require('google-auth-library');
const auth = new GoogleAuth({
  keyFile: './lapor-kominfo-4e3ee7663c63.json', // Path to your downloaded JSON key file
  scopes: 'https://www.googleapis.com/auth/firebase.messaging'
});

async function getAccessToken() {
  const client = await auth.getClient();
  const accessToken = await client.getAccessToken();
  return accessToken.token;
}

getAccessToken().then(token => {
  console.log('Generated OAuth2 token:', token);
  // Use this token for your Firebase request
}).catch(error => {
  console.error('Error generating token:', error);
});


// token generate, run this command -> node .\generateTokenFCM.js
// ya29.c.c0ASRK0GZAYkuSAG6tSWUlJJtNxolZFxXLVnNZn5FPKxUwvxWPGLTCHjkyMe2rpJGHIIGYuYUb7wCLh23_ka0HZjxbXzXwGHqxY4HqvvMXvFH0jAnxSuUASrfK58R4N4REA10HKVq2bvdPBweA3K8sqF5_OBi8syRg1KK5NIFiE52soP1fuYS7P6kUxIb4CeMXIiP9U9laWaF-YSxvhce8INpI2s4mXW66_TBtn0rsHzd7jr0xdvUGZb_h2U2AETm0oq6AmQDE2tqh6Mi3AhvqJJqZtTSK1pszcbTJhgYXQNVl0OXhaa6pqW5AoNC6zL7aJSYj6CiMw8yR7CFciiY49Hwm9TIWwf_-TRz8FMlx4HJYPJ7AYIiJ5x4lUAN387KJeavzbtaO_r29Ropoh227uQ7IQg4eoO7V4pWOl7sFM0o4jpu99q_QxbmotUlv30yd-ZyIeIFm0qw8Iq_Ba8mF8jkhOkbI0wbMfVUIgFlddSqk2Xe0dUofruwBs1yySMpraWUkdWZtnJ2xJzqIWnxMIM_UsSx5bkoQahYydzmsZhckYI7-o-ZIy6q0phf82nIkky2iOqwFWu3gl6dv9hz7hSgdeaJSdYJmSpegbuvRzb2sodOnj03ztcMgpt_-z102Skyly1gSJSrQ1eBd-8WMW9_WpzoJkIffUnvorx3_tp5VuriIQ97slSSvBp4s5057WXWhIijrIJS-xzR9jOhn9ksoVqSI7OUb0-3SW17j7UVpWV5Bw2l0U9cgk8B3jXBQF2dY4OS3gBBsh21p_qI1qmfy9c7IR-Xj9Xxc5Z4ejzrlQuQBfpV0wBfSXg8fSsZta7Zlrkoz9tp_5cwaw-1v6oczs_8Bs-buI9Qxg0VIg8uIOzRbZvndnR7em71IQ8XYs76lUz6cgW-O0X9RRga13tyu9BtuduFMxfdn_46IVjZ0FaeznOrd8k_WkQ-1vsspk75y4Wb3Bqn6xp_9Z1o1Q2W6UZ7_uy5smmX32y_4iuIir5jkMzeelmS