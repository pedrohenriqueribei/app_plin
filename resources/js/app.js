import './bootstrap';

import './cep-autofill';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import Inputmask from "inputmask";

Inputmask({"mask": "999.999.999-99"}).mask(document.querySelectorAll("#cpf"));
Inputmask("(99) 99999-9999").mask("#telefone");
Inputmask({"mask": "00.000.000/0000-00"}).mask(document.querySelectorAll("#cnpj"));
Inputmask({"mask": "99.999-999"}).mask(document.querySelectorAll("#cep"));