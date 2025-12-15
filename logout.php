<?php
session_start();
session_unset(); // limpa todas as variáveis de sessão
session_destroy(); // destrói a sessão atual
header("Location: index.html"); // redireciona pra página inicial
exit;
