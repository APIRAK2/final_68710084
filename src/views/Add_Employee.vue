<template>
  <div class="container mt-4 col-md-4 bg-body-secondary ">
    <h2 class="text-center mb-3">ลงทะเบียน</h2>
    <form @submit.prevent="addData">
      <div class="mb-2">
        <input v-model="employee.firstName" class="form-control" placeholder="ชื่อ" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.lastName" class="form-control" placeholder="นามสกุล" required />
      </div>
      <div class="mb-2">
        <textarea v-model="employee.address" class="form-control" placeholder="ที่อยู่" rows="3"></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label">รูปพนักงาน</label>
        <input type="file" class="form-control" accept="image/*" @change="handleImageChange" />
        <img v-if="imagePreview" :src="imagePreview" alt="ตัวอย่างรูปพนักงาน" class="employee-preview mt-2" />
      </div>
      <div class="mb-2">
        <input  v-model="employee.phone" class="form-control" placeholder="เบอร์โทร" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.username" class="form-control" placeholder="ชื่อผู้ใช้" required />
      </div>
      <div class="mb-2">
        <input type="password" v-model="employee.password" class="form-control" placeholder="รหัสผ่าน" required />
      </div>
      <div class="text-center mt-4 ">
      <button type="submit" class="btn btn-primary mb-4">บันทึก</button> &nbsp;
      <button type="reset" class="btn btn-secondary mb-4">ยกเลิก</button>
      </div>
    </form>

    <div v-if="message" class="alert alert-info mt-3">
      {{ message }}
    </div>
  </div>
</template>


<script>
export default {
  data() {
    return {
      employee: {
        firstName: "",
        lastName: "",
        address: "",
        phone: "",
        username: "",
        password: ""
      },
      imageFile: null,
      imagePreview: "",
      message: ""
    };
  },
  methods: {
    handleImageChange(event) {
      this.imageFile = event.target.files?.[0] || null;
      this.imagePreview = "";
      if (this.imageFile) {
        const reader = new FileReader();
        reader.onload = () => { this.imagePreview = reader.result; };
        reader.readAsDataURL(this.imageFile);
      }
    },
    async addData() {
      try {
        const formData = new FormData();
        Object.entries(this.employee).forEach(([key, value]) => formData.append(key, value || ""));
        if (this.imageFile) formData.append("image", this.imageFile);
        const res = await fetch("http://localhost/project-68710084-2/php_api/add_employee.php", {
          method: "POST",
          body: formData
        });
        const data = await res.json();
        this.message = data.message;

        if (data.success) {
          // ✅ เคลียร์ข้อมูลใน textbox หลังบันทึกสำเร็จ
          this.employee = { firstName: "", lastName: "", address: "", phone: "", username: "", password: "" };
          this.imageFile = null;
          this.imagePreview = "";
          this.$el.querySelector('input[type="file"]').value = "";
        }

      } catch (err) {
        this.message = "เกิดข้อผิดพลาด: " + err.message;
      }
    }
  }
}
</script>

<style scoped>
.employee-preview { width: 120px; height: 120px; object-fit: cover; border-radius: 10px; }
</style>
