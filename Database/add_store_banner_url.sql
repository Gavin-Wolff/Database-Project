-- Apply once to an existing smartbase database created before BannerURL was added.
ALTER TABLE `store`
  ADD COLUMN `BannerURL` varchar(500) DEFAULT NULL;
