const DEFAULT_PHOTO_FALLBACK =
    "data:image/svg+xml;utf8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22160%22 height=%22160%22 viewBox=%220 0 160 160%22%3E%3Crect width=%22160%22 height=%22160%22 rx=%2212%22 fill=%22%23e5e7eb%22/%3E%3Ccircle cx=%2280%22 cy=%2262%22 r=%2228%22 fill=%22%239ca3af%22/%3E%3Cpath d=%22M30 144c6-26 26-40 50-40s44 14 50 40%22 fill=%22%239ca3af%22/%3E%3C/svg%3E";

export default function dashboardPage(dashboardData = []) {
    return {
        dashboardData,
        fallbackUrl: DEFAULT_PHOTO_FALLBACK,
        uploadingId: null,
        uploadErrors: {},

        photoGuideOpen: false,
        pendingUploadStudent: null,

        setUploadError(studentId, message = null) {
            this.uploadErrors = {
                ...(this.uploadErrors || {}),
                [studentId]: message,
            };
        },

        handlePhotoError(event, student) {
            const img = event?.target;
            if (!img) return;

            if (img.src !== this.fallbackUrl) {
                img.src = this.fallbackUrl;
            }

            if (student) {
                student.photo_path = null;
            }
        },

        async uploadPhoto(event, student) {
            const file = event?.target?.files?.[0];
            if (!file || !student) return;

            this.uploadingId = student.id;
            this.setUploadError(student.id, null);

            const formData = new FormData();
            formData.append("photo", file);

            const csrfToken =
                document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute("content") || "";

            try {
                const response = await fetch(student.photo_upload_url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                    body: formData,
                });

                const rawText = await response.text();
                let data = {};

                try {
                    data = rawText ? JSON.parse(rawText) : {};
                } catch {
                    this.setUploadError(
                        student.id,
                        "Respons server tidak valid.",
                    );
                    return;
                }

                if (!response.ok) {
                    const firstValidationError =
                        data?.errors && typeof data.errors === "object"
                            ? Object.values(data.errors).flat()[0]
                            : null;

                    this.setUploadError(
                        student.id,
                        firstValidationError ||
                            data.message ||
                            "Gagal mengunggah foto.",
                    );
                    return;
                }

                if (data.photo_path) {
                    student.photo_path = data.photo_path;
                }

                this.setUploadError(student.id, null);
            } catch {
                this.setUploadError(student.id, "Terjadi kesalahan jaringan.");
            } finally {
                this.uploadingId = null;
                if (event?.target) {
                    event.target.value = "";
                }
            }
        },

        openPhotoGuideModal(student) {
            if (!student) return;
            this.pendingUploadStudent = student;
            this.photoGuideOpen = true;
        },

        closePhotoGuideModal(clearStudent = true) {
            this.photoGuideOpen = false;
            if (clearStudent) {
                this.pendingUploadStudent = null;
            }
        },

        confirmPhotoGuideAndPick(inputEl) {
            if (!this.pendingUploadStudent || !inputEl) return;
            this.closePhotoGuideModal(false);
            inputEl.click();
        },
    };
}
