-- Update live_chats table untuk support guest chat
ALTER TABLE live_chats 
ADD COLUMN guest_name VARCHAR(255) DEFAULT NULL AFTER user_id,
ADD COLUMN guest_email VARCHAR(255) DEFAULT NULL AFTER guest_name,
MODIFY user_id INT DEFAULT NULL,
ADD CONSTRAINT check_guest_or_user CHECK (user_id IS NOT NULL OR (guest_name IS NOT NULL AND guest_email IS NOT NULL));

-- Update live_chat_messages table untuk support guest sender
ALTER TABLE live_chat_messages 
MODIFY sender_id INT DEFAULT NULL,
ADD COLUMN guest_sender TINYINT(1) DEFAULT 0;
