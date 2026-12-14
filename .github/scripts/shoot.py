import socket, sys, time

sock, out = sys.argv[1], sys.argv[2]
s = socket.socket(socket.AF_UNIX)
s.settimeout(10)
s.connect(sock)
time.sleep(0.2)
try:
    s.recv(65536)
except Exception:
    pass
s.sendall(f"screendump {out}\n".encode())
time.sleep(1.5)
try:
    s.recv(65536)
except Exception:
    pass
print("shot", out)