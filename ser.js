const express = require('express');
const http = require('http');
const socketIO = require('socket.io');
const cors = require('cors');

const app = express();

// Enable CORS for all requests (important for different origins)
app.use(cors());

// Middleware to parse JSON bodies
app.use(express.json());

// Create an HTTP server and integrate it with Socket.IO
const server = http.createServer(app);
const io = socketIO(server, {
    cors: {
        origin: '*',  // Allows all origins, adjust for security if needed
    }
});

// Handle POST requests to '/'
// This is where you'll receive the data to broadcast to clients
app.post('/', (req, res) => {
    const data = req.body;
    console.log('📥 Event Received:', data);

    // Broadcast the received data to all connected clients
    io.emit('product-event', data);
    res.send({ status: 'ok' });
});

// Listen for new client connections
io.on('connection', socket => {
    console.log('✅ Client connected:', socket.id);

    // Optional: Listen for client-specific events
    socket.on('disconnect', () => {
        console.log('❌ Client disconnected:', socket.id);
    });
});

// Start the server on the desired IP (e.g., 192.168.10.61) and port 3000
const IP_ADDRESS = '192.168.10.61';  // Bind to all network interfaces (accessible from any device)
const PORT = 3000;  // Port 3000 (make sure it's available and not blocked)

server.listen(PORT, IP_ADDRESS, () => {
    console.log(`🚀 Socket.IO Server running on http://${IP_ADDRESS}:${PORT}`);
});
