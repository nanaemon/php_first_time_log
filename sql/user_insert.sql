--pass:admin1234
INSERT INTO users (email, password_hash, role)
VALUES (
  'admin@example.com',
  '$2y$10$D5VKCjoL6xC2Xn8iRv9fO.hVd1zzZ6YA.YPNQTH18Z25B8z0sdVc.',
  'admin'
);


--pass:user1234
INSERT INTO users (email, password_hash, role)
VALUES (
  'user@example.com',
  '$2y$10$wXtRAsaLDgcpuBjdpcS0EOREpt3P8g0lfhiaYG1AJ1agLo4WIDCJq',
  'user'
);

--pass:user2234
INSERT INTO users (email, password_hash, role)
VALUES (
  'user2@example.com',
  '$2y$10$4o.uMFaicz9QCKDf3/LcbO9OdvxLoaHEm5vsK5jb4UkBoPidAW03e',
  'user'
);
