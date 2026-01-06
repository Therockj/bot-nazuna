const express = require("express");
const nodemailer = require("nodemailer");
const cors = require("cors");

const app = express();
app.use(express.json());
app.use(cors());

app.post("/enviar", async (req, res) => {
  const { email, codigo } = req.body;

  const transporter = nodemailer.createTransport({
    service: "gmail",
    auth: {
      user: "SEU_EMAIL@gmail.com",
      pass: "SUA_SENHA_DE_APP"
    }
  });

  const mailOptions = {
    from: "Victor e Valentina <SEU_EMAIL@gmail.com>",
    to: email,
    subject: "Código de confirmação",
    text: `Seu código de verificação é: ${codigo}`
  };

  try {
    await transporter.sendMail(mailOptions);
    res.json({ ok: true });
  } catch (erro) {
    res.json({ ok: false, erro: erro.toString() });
  }
});

app.listen(3000, () => console.log("Servidor rodando em http://localhost:3000"));
