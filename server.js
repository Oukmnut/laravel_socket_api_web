const express = require('express');
const http = require('http');
const socketIO = require('socket.io');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

const server = http.createServer(app);
const io = socketIO(server, {
    cors: { origin: '*' }
});

app.post('/', (req, res) => {
    const data = req.body;
    console.log('📥 Event Received:', data);

    io.emit('product-event', data); // broadcast to all clients
    res.send({ status: 'ok' });
});

io.on('connection', socket => {
    console.log('✅ Client connected:', socket.id);
});

server.listen(3000, () => console.log('🚀 Socket.IO Server running on http://localhost:3000'));
