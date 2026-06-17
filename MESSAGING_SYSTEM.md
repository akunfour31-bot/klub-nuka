# 📬 MESSAGING SYSTEM - IMPLEMENTATION GUIDE

## ✅ Apa yang Sudah Dibuat

### 1. **Database**
- ✅ Migration: `database/migrations/2026_06_08_create_messages_table.php`
  - Table `messages` dengan fields: sender_id, recipient_id, content, is_read, read_at, timestamps
  - Foreign keys dan indexes sudah ter-setup

### 2. **Models**
- ✅ `app/Models/Message.php`
  - Relationships: sender(), recipient()
  - Scopes: unread(), conversation(), forUser()
  - Methods: markAsRead(), getFormattedTimeAttribute()

- ✅ Updates di `app/Models/User.php`
  - Relationships: sentMessages(), receivedMessages()
  - Accessor: unread_messages_count

### 3. **Controller**
- ✅ `app/Http/Controllers/MessageController.php`
  - Methods: inbox(), show(), store()
  - API routes: getUnreadCount(), getRecentConversations()
  - Validation & error handling untuk coach-member conversation

### 4. **Routes**
- ✅ Routes di `routes/web.php`
  - GET `/messages` → inbox (list percakapan)
  - GET `/messages/user/{user}` → show (detail percakapan)
  - POST `/messages/user/{user}` → store (kirim pesan)
  - API routes untuk AJAX

### 5. **Views**
- ✅ `resources/views/messages/inbox.blade.php` - Daftar percakapan
- ✅ `resources/views/messages/show.blade.php` - Detail chat
- ✅ Icon component di `resources/views/components/icons/message.blade.php`

### 6. **UI Integration**
- ✅ Sidebar messaging link di `resources/views/layouts/dashboard.blade.php`
- ✅ Unread badge counter

---

## 🚀 CARA MENGINSTALL

### Step 1: Run Migration
```bash
php artisan migrate
```

### Step 2: Clear Cache (Optional)
```bash
php artisan cache:clear
php artisan config:clear
```

### Step 3: Test di Browser
1. Login sebagai Member atau Coach
2. Lihat di sidebar → ada link "Pesan" baru
3. Klik "Pesan" untuk masuk ke inbox
4. Pilih percakapan atau cari user untuk mulai chat

---

## 📋 FEATURES YANG SUDAH BERFUNGSI

✅ **Inbox View**
- List semua percakapan
- Unread badge count
- Last message preview
- Timestamp
- Unread indicator

✅ **Chat/Conversation View**
- Display semua messages
- Auto-scroll ke bottom
- Message status (read/unread)
- Sender differentiation (left/right)
- Send message form
- Error handling

✅ **Validation**
- Member hanya bisa chat dengan coach (tidak bisa chat dengan member lain)
- Content validation (required, min 1 char, max 5000 chars)
- User authentication & authorization

✅ **Real-time Features** (Basic)
- Auto-mark messages as read
- Unread count badge di sidebar
- Auto-scroll messages

---

## 🔧 FUTURE ENHANCEMENTS

Fitur yang bisa ditambahkan:
- [ ] Real-time messaging dengan WebSocket/Pusher
- [ ] Typing indicator ("User is typing...")
- [ ] Message search functionality
- [ ] Message reactions (emoji)
- [ ] File/image upload
- [ ] Message delete/edit
- [ ] Message notifications (email, SMS)
- [ ] Group messaging
- [ ] Message templates (quick replies)
- [ ] Chat history export

---

## 📝 DATABASE SCHEMA

```sql
CREATE TABLE messages (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  sender_id BIGINT NOT NULL,
  recipient_id BIGINT NOT NULL,
  content TEXT NOT NULL,
  is_read BOOLEAN DEFAULT FALSE,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
  
  INDEX(sender_id, recipient_id),
  INDEX(recipient_id, is_read),
  INDEX(created_at)
);
```

---

## 🎯 USAGE EXAMPLES

### Get Unread Count
```php
$count = auth()->user()->unread_messages_count;
```

### Get Conversation Between Two Users
```php
$messages = Message::conversation($userId1, $userId2)->get();
```

### Mark Message as Read
```php
$message->markAsRead();
```

### Get Recent Conversations
```php
$conversations = Message::groupConversations($messages, $userId);
```

---

## ⚠️ TROUBLESHOOTING

**Problem: Sidebar link tidak muncul**
- Check if authenticated
- Check user role (member/coach)

**Problem: Pesan tidak terkirim**
- Check migration sudah jalan (`php artisan migrate`)
- Check form submission (validate CSRF token)
- Check database connection

**Problem: Unread count tidak update**
- Need to refresh page atau buat AJAX poller
- Akan diimplementasikan di fase 2 (real-time)

---

## 📞 API ENDPOINTS (untuk AJAX/Frontend)

```
GET  /messages/api/unread-count
     → Returns: { unread_count: 5 }

GET  /messages/api/recent
     → Returns: Array of recent conversations
```

---

Selesai! Messaging system sudah siap digunakan. 🎉
Jika ada pertanyaan atau butuh modifikasi, silakan tanyakan.
