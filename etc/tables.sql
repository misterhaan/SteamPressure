create table users (
  id bigint unsigned primary key not null comment 'steamID64',
  name varchar(64) comment 'steamID',
  custom varchar(64) comment 'customURL',
  avatar varchar(128) comment 'avatarIcon',
  privacy enum(
    'private',
    'friendsonly',
    'friendsfriendsonly',
    'usersonly',
    'public'
  ) comment 'privacyState',
  gamefilter tinyint unsigned not null default 15 comment 'only show games whose specs match this filter',
  userchk int comment 'timestamp when user information was last checked',
  gameschk int comment 'timestamp when games list was last checked',
  friendschk int comment 'timestamp when friend list was last checked',
  lastpage int comment 'timestamp when a SteamPressure page was last requested'
);

create table friends (
  user bigint unsigned not null comment 'ID of user who owns this friendship',
  friend bigint unsigned not null comment 'ID of friend',
  unique(user, friend),
  weight tinyint unsigned not null default 1 comment 'how many people this friend should count as when calculating pressures'
);

create table usergames (
  user bigint unsigned not null comment 'ID of user who owns this game or has friends who own this game',
  game int unsigned not null comment 'appID',
  unique(user, game),
  owned enum('no', 'yes'),
  index(user, owned),
  pressure decimal(5,2) comment 'percentage of friends who own this game',
  calc int comment 'timestamp when pressure last calculated'
);

create table games (
  id int unsigned primary key not null comment 'appID',
  name varchar(64),
  logo varchar(128) comment 'logo',
  specs tinyint unsigned comment '1 = co-op, 2 = multiplayer, 4 = achievements, 8 = leaderboards'
);

create table stats (
  date varchar(10) primary key not null,
  users int,
  totalusers int
);
