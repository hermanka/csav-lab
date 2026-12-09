FROM alpine:3.20
ARG HOST
COPY common/ /
COPY ${HOST}/ /
RUN chmod -R a+rX / 2>/dev/null; chmod a+rx /usr/local/bin/* 2>/dev/null; true
USER 65534
CMD ["/usr/local/bin/start"]
