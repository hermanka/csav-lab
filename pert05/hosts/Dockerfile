FROM alpine:3.20
COPY bin/ /usr/local/bin/
COPY deps.conf /etc/opsview/deps.conf
RUN chmod a+rx /usr/local/bin/* && chmod a+r /etc/opsview/deps.conf
USER 65534
CMD ["/usr/local/bin/start"]
