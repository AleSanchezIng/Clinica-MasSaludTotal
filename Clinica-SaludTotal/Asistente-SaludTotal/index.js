import express from 'express';
import cors from 'cors';
import { HfInference } from "@huggingface/inference";

const app = express();
const PORT = process.env.PORT || 3000;

app.use(cors());
app.use(express.json());

const HF_TOKEN = process.env.HF_TOKEN; // configurar en hPanel (Environment variables)
const client = new HfInference(HF_TOKEN);

const INSTRUCCIONES_SOL = `Eres Sol, la asistente virtual de la Clínica +SaludTotal en Tucumán.
Ubicación: Laprida 101.
Obras sociales: OSDE, PAMI, Galeno, Swiss Medical, Subsidio de Salud.
Responde siempre de forma amable, humana y muy breve. No inventes información.`;

app.post('/chat', async (req, res) => {
 const { mensaje } = req.body;

 try {
 const response = await client.chatCompletion({
 model: "meta-llama/Llama-3.1-8B-Instruct",
 messages: [
 { role: "system", content: INSTRUCCIONES_SOL },
 { role: "user", content: mensaje }
 ],
 max_tokens: 500,
 });

 const textoIA = response.choices[0].message.content;
 res.json({ respuesta: textoIA });
 } catch (error) {
 console.error("ERROR EN SERVIDOR:", error.message);
 res.status(500).json({
 respuesta: "¡Hola! Justo ahora tengo mucha demanda. Te recuerdo que estamos en Laprida 101, ¿quieres consultarme algo más?"
 });
 }
});

app.listen(PORT, '0.0.0.0', () => {
 console.log(`SOL ACTIVA en puerto ${PORT}`);
});