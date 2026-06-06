-- Run this on your MySQL database to add document photo columns and name/address columns to tblbooking
ALTER TABLE `tblbooking`
  ADD COLUMN `a_photo_front` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN `a_photo_back` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN `dl_photo_front` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN `dl_photo_back` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN `FullName` varchar(120) DEFAULT NULL AFTER `userEmail`,
  ADD COLUMN `Address` varchar(255) DEFAULT NULL AFTER `FullName`;
