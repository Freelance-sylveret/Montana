<?php
// Configuration du site La Montana
const DB_HOST = 'localhost';
const DB_NAME = 'montana';
const DB_USER = 'root';
const DB_PASS = ''; // mot de passe MySQL WAMP (vide par défaut)

const ADMIN_PASS = 'admin123';          // mot de passe de la page admin — À CHANGER
const GERANT_WHATSAPP = '2250700000000'; // numéro WhatsApp du gérant (format international)

// Optionnel : notification automatique via WhatsApp Business Cloud API
// Laisser vide si non configuré (le bouton "Notifier" dans admin.php reste utilisable)
const WA_PHONE_ID  = '';
const WA_API_TOKEN = '';
